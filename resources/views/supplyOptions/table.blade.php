<table class="w-full text-sm text-left rtl:text-right text-gray-500">
  <thead class="text-xs text-gray-700 uppercase bg-gray-50">
      <tr>
        <th scope="col" class="px-3 py-2">ID</th>
        <th scope="col" class="px-3 py-2">Medication</th>
        <th scope="col" class="px-3 py-2">Dose</th>
        <th scope="col" class="px-3 py-2">Usage Frequency</th>
        <th scope="col" class="px-3 py-2">Usage Frequency Times</th>
        <th scope="col" class="px-3 py-2">No Of Months</th>
        <th scope="col" class="px-3 py-2">Shipping Frequency</th>
        <th scope="col" class="px-3 py-2">Is Doctor Visit Waived?</th>
        <th scope="col" class="px-3 py-2">Doctor Visit Charges</th>
        <th scope="col" class="px-3 py-2">Is Popular?</th>
        <th scope="col" class="px-3 py-2">Is Default?</th>
        <th scope="col" class="px-3 py-2">Is Active?</th>
        <th scope="col" class="px-3 py-2">Action</th>
      </tr>
  </thead>
  <tbody>
    @forelse ($supplyOptions as $supplyOption)
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2">{{ $supplyOption->id }}</td>
        <td class="px-3 py-2">{{ $supplyOption->usageFrequency->dose->medication->name }}</td>
        <td class="px-3 py-2">{{ $supplyOption->usageFrequency->dose->dose_title }}</td>
        <td class="px-3 py-2">{{ $supplyOption->usageFrequency->frequency }}</td>
        <td class="px-3 py-2">{{ $supplyOption->usageFrequency->frequency_times }}</td>
        <td class="px-3 py-2">{{ $supplyOption->no_of_months }}</td>
        <td class="px-3 py-2">{{ $supplyOption->shipping_frequency }}</td>
        <td class="px-3 py-2">{{ $supplyOption->doctor_visit_waived ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{{ $supplyOption->doctor_visit_charges }}</td>
        <td class="px-3 py-2">{{ $supplyOption->is_most_popular ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{{ $supplyOption->is_default ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{!! $supplyOption->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">InActive</span>' !!}</td>
        <td class="px-3 py-2">
          <a href="{{ route('supplyOptions.edit', $supplyOption->id) }}" class="btn">Edit</a>
        </td>
      </tr>
    @empty
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2 text-center" colspan="13">{{ __('No Records Found') }}</td>
      </tr>
    @endforelse
  </tbody>
</table>