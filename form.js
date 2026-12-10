const $ = (s) => document.querySelector(s);
const schoolPicker = $("#createSchool");
if (schoolPicker) {
	schoolPicker.addEventListener("change", (e) => {
		$("#otherSchool").hidden = e.target.value !== "__other";
	});
}
$("#career").addEventListener("change", (e) => {
	$("#otherCareer").hidden = e.target.value !== "__other";
});
$("#photo").addEventListener("change", (e) => {
	const f = e.target.files[0];
	if (!f) return;
	if (f.size > 5 * 1024 * 1024) {
		alert("Photo must be under 5 MB");
		e.target.value = "";
		return;
	}
	const p = $("#preview");
	p.src = URL.createObjectURL(f);
	p.hidden = false;
});
