<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <title>Image Crop</title>

    <!-- Vue -->
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>

    <!-- Cropper CSS -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">

    <!-- Cropper JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

</head>
<body>

<div id="app">

    <input type="file" @change="loadImage">

    <br><br>

    <img id="image" :src="imageUrl" v-if="imageUrl" style="max-width:400px;">

    <br><br>

    <button @click="cropImage">
        Crop and Save
    </button>

</div>

<script src="js/app.js"></script>

</body>
</html>