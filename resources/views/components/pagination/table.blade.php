@props(['tableColumns', 'tableData'])
<table class="w-full text-sm text-left rtl:text-right text-gray-500">
    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
        <tr>
            @foreach (array_values($tableColumns) as $heading)
                <th scope="col" class="px-3 py-2">
                    {!! $heading !!}
                </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse ($tableData as $values)
            <tr class="bg-white border-b dark:bg-gray-800 text-xs">
                @foreach (array_keys($tableColumns) as $column)
                    <td class="px-3 py-2">
                        {!! $values[$column] !!}
                    </td>
                @endforeach
            </tr>
        @empty
        <tr class="bg-white border-b dark:bg-gray-800 text-xs">
            <td class="px-3 py-2 text-center" colspan="{{count($tableColumns)}}">
                {{ __('No Records Found') }}
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
