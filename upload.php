<?php

if(isset($_FILES['croppedImage']))
{
    $tmpName =
        $_FILES['croppedImage']['tmp_name'];

    $fileName =
        'uploads/' . time() . '.png';

    move_uploaded_file($tmpName, $fileName);

    echo "Image Saved Successfully";
}

?>