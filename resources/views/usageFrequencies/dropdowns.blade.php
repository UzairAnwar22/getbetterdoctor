<option value=""> -- Select usage frequency -- </option>

@foreach ($usageFrequencies as $usageFrequency)
  <option value="{{ $usageFrequency->id }}">{{ $usageFrequency->frequency_times . ' - ' . $usageFrequency->frequency }}</option>
@endforeach