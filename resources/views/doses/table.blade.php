<table class="w-full text-sm text-left rtl:text-right text-gray-500">
  <thead class="text-xs text-gray-700 uppercase bg-gray-50">
      <tr>
        <th scope="col" class="px-3 py-2">ID</th>
        <th scope="col" class="px-3 py-2">Medication</th>
        <th scope="col" class="px-3 py-2">Title</th>
        <th scope="col" class="px-3 py-2">Price</th>
        <th scope="col" class="px-3 py-2">Is Popular?</th>
        <th scope="col" class="px-3 py-2">Is Default?</th>
        <th scope="col" class="px-3 py-2">Is Active?</th>
        <th scope="col" class="px-3 py-2">Action</th>
      </tr>
  </thead>
  <tbody>
    @forelse ($doses as $dose)
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2">{{ $dose->id }}</td>
        <td class="px-3 py-2">{{ $dose->medication->name }}</td>
        <td class="px-3 py-2">{{ $dose->dose_title }}</td>
        <td class="px-3 py-2">{{ $dose->price_per_dose }}</td>
        <td class="px-3 py-2">{{ $dose->is_most_popular ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{{ $dose->is_default ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{!! $dose->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">InActive</span>' !!}</td>
        <td class="px-3 py-2">
          <a href="{{ route('doses.edit', $dose->id) }}" class="btn">Edit</a>
        </td>
      </tr>
    @empty
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2 text-center" colspan="8">{{ __('No Records Found') }}</td>
      </tr>
    @endforelse
  </tbody>
</table>