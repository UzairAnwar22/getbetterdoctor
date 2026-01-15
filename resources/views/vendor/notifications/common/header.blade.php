@php

    $imagePath = public_path('build/images/gbd_Logo.svg');

    // Get the image content from the URL
    $imageContent = file_get_contents($imagePath);

    // Encode the image content to base64
    $base64Image = base64_encode($imageContent);

    // Get the MIME type of the image
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_buffer($finfo, $imageContent);
    finfo_close($finfo);

    // Combine the MIME type and the base64 encoded string
    $base64ImageWithPrefix = 'data:' . $mimeType . ';base64,' . $base64Image;

@endphp
<img src="{{$base64ImageWithPrefix}}" style="width: 215px; display: block; margin: 20px auto" />
