<table class="w-full text-sm text-left rtl:text-right text-gray-500">
  <thead class="text-xs text-gray-700 uppercase bg-gray-50">
      <tr>
        <th scope="col" class="px-3 py-2">ID</th>
        <th scope="col" class="px-3 py-2">Treatment</th>
        <th scope="col" class="px-3 py-2">MD Id</th>
        <th scope="col" class="px-3 py-2">Name</th>
        <th scope="col" class="px-3 py-2">Slug</th>
        <th scope="col" class="px-3 py-2">Image</th>
        <th scope="col" class="px-3 py-2">Short Desc</th>
        <th scope="col" class="px-3 py-2">Generic Name</th>
        <th scope="col" class="px-3 py-2">Generic Form</th>
        <th scope="col" class="px-3 py-2">Sort</th>
        <th scope="col" class="px-3 py-2">Is Active?</th>
        <th scope="col" class="px-3 py-2">Action</th>
      </tr>
  </thead>
  <tbody>
    @forelse ($medications as $medication)
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2">{{ $medication->id }}</td>
        <td class="px-3 py-2">{{ $medication->treatment->name }}</td>
        <td class="px-3 py-2">{{ $medication->md_ques_id }}</td>
        <td class="px-3 py-2">{{ $medication->name }}</td>
        <td class="px-3 py-2">{{ $medication->slug }}</td>
        <td><img src="{{ $medication->image }}" height="50" width="80"></td>
        <td class="px-3 py-2">{{ $medication->short_desc }}</td>
        <td class="px-3 py-2">{{ $medication->generic_name }}</td>
        <td class="px-3 py-2">{{ $medication->generic_form }}</td>
        <td class="px-3 py-2">{{ $medication->sort }}</td>
        <td class="px-3 py-2">{!! $medication->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">InActive</span>' !!}</td>
        <td class="px-3 py-2">
          <a href="{{ route('medications.edit', $medication->id) }}" class="btn">Edit</a>
        </td>
      </tr>
    @empty
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2 text-center" colspan="11">{{ __('No Records Found') }}</td>
      </tr>
    @endforelse
  </tbody>
</table>