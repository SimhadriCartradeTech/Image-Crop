Vue.createApp({
    data() {
        return {
            imageUrl: "",
            cropper: null
        }
    },

    methods: {

        loadImage(event) {

            const file = event.target.files[0];

            this.imageUrl = URL.createObjectURL(file);

            this.$nextTick(() => {

                const image =document.getElementById("image");

                if(this.cropper) {
                    this.cropper.destroy();
                }

                this.cropper = new Cropper(image, {
                    aspectRatio: 1,
                    viewMode: 1
                });

            });

        },

        cropImage() {
             if(!this.cropper){
                alert("Please upload Image first");
                return;
            }

            const canvas = this.cropper.getCroppedCanvas(); // Contains only cropped part

            canvas.toBlob((blob) => { // convert canvas into actual image file

                const formData = new FormData(); // to send the data to the server

                formData.append(
                    "croppedImage",
                    blob,
                    "crop.png"
                );

                fetch("upload.php", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.text())
                .then(data => {
                    alert(data);
                });

            });

        }

    }

}).mount("#app");


