/* Maarsen Media Core – section editor and city fields */
(function ($) {
	"use strict";

	function el(tag, cls, txt) { var e = document.createElement(tag); if (cls) e.className = cls; if (txt != null) e.textContent = txt; return e; }
	function btn(txt, title, fn) { var b = el("button", "button button-small", txt); b.type = "button"; if (title) b.title = title; b.addEventListener("click", function (e) { e.preventDefault(); fn(); }); return b; }

	/* Renders all fields of a schema into a container and writes into the data object */
	function renderFields(box, schema, data, onChange) {
		Object.keys(schema).forEach(function (key) {
			var f = schema[key], type = f[0], label = f[1], extra = f[2];
			if (type === "heading") { box.appendChild(el("h3", "mmc-h", label)); return; }
			var row = el("div", "mmc-field mmc-" + type);
			row.appendChild(el("label", "", label));
			if (type === "text" || type === "url" || type === "number") {
				var i = el("input"); i.type = type === "number" ? "number" : "text"; i.value = data[key] != null ? data[key] : ""; i.className = "widefat";
				i.addEventListener("input", function () { data[key] = i.value; onChange(false); });
				row.appendChild(i);
			} else if (type === "textarea" || type === "rich") {
				var t = el("textarea"); t.rows = type === "rich" ? 6 : 3; t.className = "widefat"; t.value = data[key] || "";
				t.addEventListener("input", function () { data[key] = t.value; onChange(false); });
				row.appendChild(t);
				if (type === "rich") row.appendChild(el("small", "", "HTML allowed: <p>, <a href>, <strong>, <ul><li>"));
			} else if (type === "select") {
				var s = el("select");
				Object.keys(extra).forEach(function (k) { var o = el("option", "", extra[k]); o.value = k; s.appendChild(o); });
				s.value = data[key] || Object.keys(extra)[0]; data[key] = s.value;
				s.addEventListener("change", function () { data[key] = s.value; onChange(false); });
				row.appendChild(s);
			} else if (type === "media") {
				var m = data[key] && typeof data[key] === "object" ? data[key] : { id: 0, url: "" }; data[key] = m;
				var prev = el("div", "mmc-prev");
				var show = function () {
					prev.innerHTML = "";
					if (m.url) {
						if (/\.(mp4|webm|mov)$/i.test(m.url)) { var v = el("video"); v.src = m.url; v.muted = true; prev.appendChild(v); }
						else { var im = el("img"); im.src = m.url; prev.appendChild(im); }
					} else prev.appendChild(el("span", "", "No file"));
				};
				show();
				row.appendChild(prev);
				row.appendChild(btn("Choose", "", function () {
					var fr = wp.media({ title: label, multiple: false });
					fr.on("select", function () {
						var a = fr.state().get("selection").first().toJSON();
						m.id = a.id; m.url = (a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url); show(); onChange(false);
					});
					fr.open();
				}));
				row.appendChild(btn("Remove", "", function () { m.id = 0; m.url = ""; show(); onChange(false); }));
			} else if (type === "items") {
				var list = Array.isArray(data[key]) ? data[key] : []; data[key] = list;
				var wrap = el("div", "mmc-items");
				var draw = function () {
					wrap.innerHTML = "";
					list.forEach(function (it, idx) {
						var r = el("div", "mmc-item");
						var bar = el("div", "mmc-bar");
						bar.appendChild(el("strong", "", "#" + (idx + 1)));
						bar.appendChild(btn("▲", "Up", function () { if (idx) { list.splice(idx - 1, 0, list.splice(idx, 1)[0]); draw(); onChange(false); } }));
						bar.appendChild(btn("▼", "Down", function () { if (idx < list.length - 1) { list.splice(idx + 1, 0, list.splice(idx, 1)[0]); draw(); onChange(false); } }));
						bar.appendChild(btn("✕", "Delete", function () { if (confirm("Delete this entry?")) { list.splice(idx, 1); draw(); onChange(false); } }));
						r.appendChild(bar);
						renderFields(r, extra, it, onChange);
						wrap.appendChild(r);
					});
					wrap.appendChild(btn("+ Add entry", "", function () { list.push({}); draw(); onChange(false); }));
				};
				draw();
				row.appendChild(wrap);
			}
			box.appendChild(row);
		});
	}

	/* ---------- Page sections ---------- */
	var root = document.getElementById("mmc-builder"), store = document.getElementById("mmc-sections-json");
	if (root && store && window.MMC_REG) {
		var REG = window.MMC_REG, secs = [];
		try { secs = JSON.parse(store.value) || []; } catch (e) { secs = []; }
		var open = {};
		var save = function () { store.value = JSON.stringify(secs); };
		var draw = function () {
			root.innerHTML = "";
			secs.forEach(function (s, i) {
				if (!REG[s.type]) return;
				s.data = s.data || {};
				var card = el("div", "mmc-sec" + (open[i] ? " open" : ""));
				var head = el("div", "mmc-sec-head");
				var name = el("button", "mmc-sec-name");
				name.type = "button";
				name.textContent = (i + 1) + ". " + REG[s.type].label + (s.data.title ? " — " + s.data.title : "");
				name.addEventListener("click", function () { open[i] = !open[i]; draw(); });
				head.appendChild(name);
				head.appendChild(btn("▲", "Move up", function () { if (i) { secs.splice(i - 1, 0, secs.splice(i, 1)[0]); open = {}; draw(); save(); } }));
				head.appendChild(btn("▼", "Move down", function () { if (i < secs.length - 1) { secs.splice(i + 1, 0, secs.splice(i, 1)[0]); open = {}; draw(); save(); } }));
				head.appendChild(btn("⧉", "Duplicate", function () { secs.splice(i + 1, 0, JSON.parse(JSON.stringify(s))); open = {}; draw(); save(); }));
				head.appendChild(btn("✕", "Delete", function () { if (confirm("Delete this section?")) { secs.splice(i, 1); open = {}; draw(); save(); } }));
				card.appendChild(head);
				var body = el("div", "mmc-sec-body");
				if (open[i]) {
					if (!Object.keys(REG[s.type].fields).length) body.appendChild(el("p", "", "Shows the normal WordPress editor content at this place."));
					renderFields(body, REG[s.type].fields, s.data, function () { save(); });
				}
				card.appendChild(body);
				root.appendChild(card);
			});
			var add = el("div", "mmc-add");
			var sel = el("select");
			sel.appendChild(el("option", "", "+ Add section …"));
			Object.keys(REG).forEach(function (k) { var o = el("option", "", REG[k].label); o.value = k; sel.appendChild(o); });
			sel.addEventListener("change", function () {
				if (!REG[sel.value]) return;
				secs.push({ type: sel.value, data: {} }); open = {}; open[secs.length - 1] = true; draw(); save();
			});
			add.appendChild(sel);
			root.appendChild(add);
		};
		draw(); save();
	}

	/* ---------- City fields ---------- */
	var oroot = document.getElementById("mmc-object"), ostore = document.getElementById("mmc-city-json");
	if (oroot && ostore && window.MMC_OBJ) {
		var obj = {};
		try { obj = JSON.parse(ostore.value) || {}; } catch (e) { obj = {}; }
		if (Array.isArray(obj)) obj = {};
		renderFields(oroot, window.MMC_OBJ, obj, function () { ostore.value = JSON.stringify(obj); });
		ostore.value = JSON.stringify(obj);
	}

	/* ---------- Character counters (SEO) ---------- */
	document.querySelectorAll(".mmc-count").forEach(function (c) {
		var inp = document.getElementById(c.getAttribute("data-for")), max = +c.getAttribute("data-max");
		if (!inp) return;
		var up = function () { var n = inp.value.length; c.textContent = n + " / " + max; c.style.color = n > max ? "#d63638" : "#646970"; };
		inp.addEventListener("input", up); up();
	});
})(jQuery);
