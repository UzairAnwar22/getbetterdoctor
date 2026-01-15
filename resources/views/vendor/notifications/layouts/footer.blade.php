<hr>
<div class="logo" style="margin-top: 20px;">
  <img src="{{ URL::asset('images/web/picture.png') }}" alt="Get Better Doctor Logo" style="max-width: 50px;">
</div>
<div class="footer">
  <p>©2025 Better-Doctor LLC</p>
  <p>2232 Dell Range Blvd, Suite 242 #5008, Cheyenne, WY 82009</p>
  <p><a href="{{ route('web.privacy-policy') }}">Privacy Policy</a>&nbsp &nbsp<a href="{{ route('web.terms-and-conditions') }}">Terms of Service</a></p>
  <p>If you would like your prescription filled with a different pharmacy, please contact support at <a href="mailto:{{ env('MAIL_SUPPORT') }}">{{ env('MAIL_SUPPORT') }}</a>.</p>
  <p>Prescription products require an online consultation with a healthcare provider who will determine if a prescription is appropriate. Restrictions apply. See website for full details and important safety information.</p>
</div>