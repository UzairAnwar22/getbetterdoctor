<h3 class="heading-h3">{{ $medication->name }}</h3>
<div class="text-block-31">{!! $medication->short_desc !!}</div>    
<div class="body-regular">{!! $medication->description !!}</div>
<div class="text-block-32">Pricing</div>
<div class="div-block-84">
	<div class="div-block-85">
		<div class="text-block-33">{{ $medication->generic_name }}</div>
	</div>
	<div class="div-block-86">
		<div class="div-block-88">
			<div class="text-block-34">$</div>
		</div>
		<div class="div-block-141">
			<div class="text-block-35">
				{{ number_format($medication->dose->price_per_dose, 0) }}
			</div>
		</div>
		<div class="div-block-87">
			<div class="text-block-36">as low as</div>
		</div>
	</div>
</div>
<div class="view-action flex gap-3">
	<button type="button" data-id="{{ $medication->id }}" data-treatmentId="{{ $medication->treatment_id }}" class="btn btn-primary btn-cart" style="max-width: 13rem">Get Started</button>
	<a role="button" href="{{ route('web.treatments.medicine', $medication->slug) }}" class="btn btn-outline-primary" style="max-width: 13rem">View Detail</a>
</div>