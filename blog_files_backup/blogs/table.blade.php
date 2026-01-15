<table class="w-full text-sm text-left rtl:text-right text-gray-500">
  <thead class="text-xs text-gray-700 uppercase bg-gray-50">
      <tr>
        <th scope="col" class="px-3 py-2">ID</th>
        <th scope="col" class="px-3 py-2">Title</th>
        <th scope="col" class="px-3 py-2">Slug</th>
        <th scope="col" class="px-3 py-2">Featured Image</th>
        <th scope="col" class="px-3 py-2">Is Featured?</th>
        <th scope="col" class="px-3 py-2">Status</th>
        <th scope="col" class="px-3 py-2">Published At</th>
        <th scope="col" class="px-3 py-2">Action</th>
      </tr>
  </thead>
  <tbody>
    @forelse ($blogs as $blog)
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2">{{ $blog->id }}</td>
        <td class="px-3 py-2">{{ $blog->title }}</td>
        <td class="px-3 py-2">{{ $blog->slug }}</td>
        <td><img src="{{ $blog->featured_image }}" height="50" width="80" onerror="this.src='{{ asset('images/web/default.png') }}'"></td>
        <td class="px-3 py-2">{{ $blog->is_featured ? 'Yes' : 'No' }}</td>
        <td class="px-3 py-2">{!! $blog->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">InActive</span>' !!}</td>
        <td class="px-3 py-2">{{ $blog->published_at ? $blog->published_at->format('Y-m-d') : 'N/A' }}</td>
        <td class="px-3 py-2">
          <a href="{{ route('blogs.edit', $blog->id) }}" class="btn">Edit</a>
        </td>
      </tr>
    @empty
      <tr class="bg-white border-b dark:bg-gray-800 text-xs">
        <td class="px-3 py-2 text-center" colspan="8">{{ __('No Records Found') }}</td>
      </tr>
    @endforelse
  </tbody>
</table>

