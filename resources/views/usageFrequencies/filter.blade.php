<select id="page-limit" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-20 p-1.5">
  <option value="1" @if (isset($filters['limit']) && $filters['limit'] == '1') selected @endif>1</option>
  <option value="10" @if (isset($filters['limit']) && $filters['limit'] == '10') selected @endif>10</option>
  <option value="25" @if (isset($filters['limit']) && $filters['limit'] == '25') selected @endif>25</option>
  <option value="50" @if (isset($filters['limit']) && $filters['limit'] == '50') selected @endif>50</option>
  <option value="100" @if (isset($filters['limit']) && $filters['limit'] == '100') selected @endif>100</option>
</select>
<span class="text-xs flex gap-x-2">
  <span>items per page</span>
  <span>|</span>
  <span class="font-semibold text-gray-900">{{ $totalUsageFrequencies }}</span>
  <span>total</span>
</span>