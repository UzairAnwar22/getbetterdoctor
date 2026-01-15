<table class="w-full text-sm text-left rtl:text-right text-gray-500">
  <thead class="text-xs text-gray-700 uppercase bg-gray-50">
      <tr>
        <th scope="col" class="px-3 py-2">ID</th>
        <th scope="col" class="px-3 py-2">Name</th>
        <th scope="col" class="px-3 py-2">Slug</th>
        <th scope="col" class="px-3 py-2">Image</th>
        <th scope="col" class="px-3 py-2">Is Show Menu?</th>
        <th scope="col" class="px-3 py-2">Is Active?</th>
        <th scope="col" class="px-3 py-2">Action</th>
      </tr>
  </thead>
  <tbody>
    @forelse ($treatments as $treatment)
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2">{{ $treatment->id }}</td>
        <td class="px-3 py-2">{{ $treatment->name }}</td>
        <td class="px-3 py-2">{{ $treatment->slug }}</td>
        <td><img src="{{ $treatment->image }}" height="50" width="80"></td>
        <td class="px-3 py-2">{{ $treatment->is_show_menu ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{!! $treatment->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">InActive</span>' !!}</td>
        <td class="px-3 py-2">
          <a href="{{ route('treatments.edit', $treatment->id) }}" class="btn">Edit</a>
        </td>
      </tr>
    @empty
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2 text-center" colspan="7">{{ __('No Records Found') }}</td>
      </tr>
    @endforelse
  </tbody>
</table>