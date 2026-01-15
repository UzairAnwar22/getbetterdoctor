<option value=""> -- Select dose -- </option>

@foreach ($doses as $dose)
  <option value="{{ $dose->id }}">{{ $dose->dose_title }}</option>
@endforeach