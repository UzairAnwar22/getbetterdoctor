<table class="w-full text-sm text-left rtl:text-right text-gray-500">
  <thead class="text-xs text-gray-700 uppercase bg-gray-50">
      <tr>
        <th scope="col" class="px-3 py-2">ID</th>
        <th scope="col" class="px-3 py-2">Medication</th>
        <th scope="col" class="px-3 py-2">Dose</th>
        <th scope="col" class="px-3 py-2">Freqeuncy Times</th>
        <th scope="col" class="px-3 py-2">Frequency</th>
        <th scope="col" class="px-3 py-2">Type</th>
        <th scope="col" class="px-3 py-2">Refill</th>
        <th scope="col" class="px-3 py-2">Quantity</th>
        <th scope="col" class="px-3 py-2">Is Popular?</th>
        <th scope="col" class="px-3 py-2">Is Default?</th>
        <th scope="col" class="px-3 py-2">Is Active?</th>
        <th scope="col" class="px-3 py-2">Action</th>
      </tr>
  </thead>
  <tbody>
    @forelse ($usageFrequencies as $usageFrequency)
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2">{{ $usageFrequency->id }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->dose->medication->name }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->dose->dose_title }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->frequency_times }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->frequency }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->type }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->refill }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->quantity }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->is_most_popular ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{{ $usageFrequency->is_default ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{!! $usageFrequency->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">InActive</span>' !!}</td>
        <td class="px-3 py-2">
          <a href="{{ route('usageFrequencies.edit', $usageFrequency->id) }}" class="btn">Edit</a>
        </td>
      </tr>
    @empty
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2 text-center" colspan="13">{{ __('No Records Found') }}</td>
      </tr>
    @endforelse
  </tbody>
</table>