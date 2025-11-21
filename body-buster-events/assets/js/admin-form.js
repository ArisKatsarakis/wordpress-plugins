function onChangeImage(event) {
	const file = event.target.files[0];
	const imagePreview = document.getElementById("event-image-preview");
	if (file && file.type.startsWith("image/")) {
		const reader = new FileReader();
		reader.onload = (e) => {
			imagePreview.src = e.target.result;
			imagePreview.style.display = "block";
		};

		reader.readAsDataURL(file);
	} else {
		imagePreview.src = "#";
		imagePreview.style.display = "none";
	}
}
