{{-- Check if the cookie is not set --}}
@if (!isset($_COOKIE['notifyDismissed']))
<div id="notify-banner" class="relative notify flex justify-between items-center p-2">
    <p class="mx-auto font-semibold text-lg text-black mb-0">✨ We're currently not accepting orders as our site is undergoing maintenance. Please check back soon!</p>
    <button id="close-banner" type="button" class="text-lg text-black right-4 cursor-pointer block h-8 w-8">
        <i class="ri-close-line"></i>
    </button>
</div>
@endif

<script>
   document.addEventListener("DOMContentLoaded",()=>{let e=document.getElementById("notify-banner");e&&(document.getElementById("close-banner").onclick=()=>{e.style.display="none",document.cookie=`notifyDismissed=true;expires=${new Date(Date.now()+864e5).toUTCString()};path=/`})});
</script>
