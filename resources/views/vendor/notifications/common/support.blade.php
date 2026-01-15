<div style="font-family: 'Roboto', sans-serif; text-align: center; margin: 0 auto; padding: 20px; line-height: 1.6;">
    @php
        $imagePath = URL::asset('images/web/picture.png');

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

    <div>
        <img src="{{ URL::asset('images/web/picture.png') }}" alt="Better Doctor" style="width: 50px; height: 50px;">
    </div>
    
    <div>
        ©2024 Better-Doctor LLC.
    </div>
    
    <div>
        2232 Dell Range Blvd, Suite 242 #5008, Cheyenne, WY 82009
    </div>
    
    <div style="margin-bottom: 20px;">
        <a href="#" style="text-decoration: underline; color: #000;">Privacy Policy</a>
        &nbsp;|&nbsp;
        <a href="#" style="text-decoration: underline; color: #000;">Terms of Service</a>
    </div>
    
    <p style="max-width: 600px; margin: 0 auto;">
         If you would like your prescription filled with a different pharmacy, please contact support at 
        <a href="mailto:support@getbetterdoctor.com" style="text-decoration: underline; color: #000;">support@getbetterdoctor.com</a>. 
        Prescription products require an online consultation with a healthcare provider who will determine if a prescription is 
        appropriate. Restrictions apply. See website for full details and important safety information.
    </p>
</div>