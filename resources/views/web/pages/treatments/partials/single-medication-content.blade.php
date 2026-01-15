@if($medication->slug == 'fast-acting-sildenafil-troche')
    <h3 class="heading-h3"> Fast Acting (&lt;15 minutes) Rapid Dissolve Tablets</h3>
@else
    <h3 class="heading-h3">{{ $medication->name }}</h3>
@endif
@if($medication->slug == 'fast-acting-sildenafil-troche')
    <div class="text-block-31">New 2-1 Treatment <br>
Sildenafil 50 mg + Tadalafil 10mg</div>
<div class="text-block-31">{{ $medication->short_desc }}</div>
@endif
<div class="body-regular">{{ $medication->description }}</div>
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
            <div class="text-block-36">
                as low as
                <!-- <br>
                per dose -->
            </div>
        </div>
    </div>
</div>
<div class="view-action flex gap-3">
    <button type="button" data-id="{{ $medication->id }}" data-treatmentId="{{ $medication->treatment_id }}" class="btn btn-primary btn-cart" style="max-width: 13rem">
        Get Started
    </button>
    {{-- <a role="button" href="{{ route('web.treatments.medicine', [
        'tratment_slug' => $medication->treatment->slug,
        'medicine_slug' => $medication->slug
    ]) }}" class="btn btn-outline-primary" style="max-width: 13rem">
        View Detail
    </a> --}}
</div>
