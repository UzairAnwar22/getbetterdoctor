<script src="{{ URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/flowbite/flowbite.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/feather-icons/feather.min.js') }}"></script>
<script src='https://cdn.jsdelivr.net/npm/toastify-js'></script>
<script src="{{ URL::asset('build/libs/choices.js/public/assets/scripts/choices.min.js') }}"></script>;
<script src="{{ URL::asset('build/libs/flatpickr/flatpickr.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/jquery-input-mask-phone-number/jquery-input-mask-phone-number.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}?v={{ time() }}"></script>
<script src="{{ URL::asset('build/libs/proper/proper.min.js') }}"></script>
<!-- HTML Editor Css -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const fileInputs = document.querySelectorAll('.preview-uploader');

    fileInputs.forEach(input => {
      input.addEventListener('change', function (e) {
        const file = e.target.files[0];

        const previewSelector = e.target.dataset.preview;
        
        const previewImage = document.querySelector(previewSelector);

        if (file && previewImage) {
          const reader = new FileReader();
        
          reader.onload = function (e) {
            previewImage.src = e.target.result;
          };
        
          reader.readAsDataURL(file);
        }
      });
    });
  });
</script>

@yield('script')
@yield('script-bottom')
