@if (!empty($tabContent))
    <div id="{{ $tabContent['id'] }}" class="progress-nav mb-4 custom-tabs">
        <ol class="tab-list flex items-center justify-between w-full text-sm font-medium text-center text-gray-500 dark:text-gray-400 sm:text-base mb-3">
            @foreach ($tabContent['tabs'] as $tab_index => $tab)
                @php
                    $id = str_slug($tab['labelText']);
                    $isActive = $tabContent['activeTab'] == $tab_index + 1 ? 'active' : 'inactive';
                    $iconActiveClass = $isActive == 'active' ? 'bg-violet-600 hover:bg-violet-700' : 'bg-gray-600 hover:bg-gray-700';
                    $textActiveClass = $isActive == 'active' ? 'text-violet-600 hover:text-violet-700' : 'text-gray-600 hover:text-gray-700';
                @endphp
                <li class="flex md:w-full items-center tab-item flex gap-x-2 items-center after:content-['/'] sm:after:hidden after:mx-2 after:text-gray-200 dark:after:text-gray-500 w-full">
                    <span class="tab-icon flex items-center justify-center w-8 h-8 border rounded-full shrink-0 border-gray-600 dark:border-gray-500 {{ $iconActiveClass }} text-white hover:text-white">
                        {{ $tab['iconText'] }}
                    </span>
                    <span class="tab-text block text-sm text-left {{ $textActiveClass }}">{{ $tab['labelText'] }}</span>
                </li>
            @endforeach
        </ol>
        <div class="form-steps">
            <div class="tab-content">
                @foreach ($tabContent['tabs'] as $tab_index => $tab)
                    @php
                        $isActive = $tabContent['activeTab'] == $tab_index + 1 ? 'active' : 'inactive';
                    @endphp
                    <div class="tab-pane @if ($isActive == 'active') active show @endif">
                        @includeIf($tabContent['targetPath'] . '.' . ($tab['tabPath'] ?? str_slug($tab['labelText'])))
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>

        function switchTab(obj, direction) {
            const tabList = $(obj).parents('.custom-tabs').find('.tab-list');
            const currentTab = $(obj).parents('.tab-pane.active');
            const currentIndex = currentTab.index();

            let targetTab;

            if (direction === 'prev') {
                targetTab = currentTab.prev('.tab-pane');
            } else if (direction === 'next') {
                targetTab = currentTab.next('.tab-pane');
            }

            if (targetTab.length) {
                currentTab.removeClass('active show');
                targetTab.addClass('active show');

                const currentLink = tabList.find('li').eq(currentIndex);
                const nextLink = tabList.find('li').eq(currentIndex + 1);

                if (direction === 'prev') {
                    const prevLink = tabList.find('li').eq(currentIndex - 1);

                    // Remove background and text classes from the current tab
                    currentLink.find('.tab-icon').removeClass('border-violet-600 bg-violet-600 hover:bg-violet-700').addClass('border-gray-600 bg-gray-600 hover:bg-gray-700');
                    currentLink.find('.tab-text').removeClass('text-violet-600 hover:text-violet-700');

                    // Add classes to the previous tab's link
                    prevLink.find('.tab-icon').removeClass('border-gray-600 bg-gray-600 hover:bg-gray-700').addClass('border-violet-600 bg-violet-600 hover:bg-violet-700');
                    prevLink.find('.tab-text').removeClass('text-gray-600 hover:text-gray-700').addClass('text-violet-600 hover:text-violet-700');
                } else if (direction === 'next') {
                    // Remove bg classes in current tab in tab-icon
                    // remove text classes in current tab in tab-text
                    currentLink.find('.tab-icon').removeClass('border-gray-600 bg-gray-600 hover:bg-gray-700').addClass('border-violet-600 bg-violet-600 hover:bg-violet-700');
                    currentLink.find('.tab-text').removeClass('text-gray-600 hover:text-gray-700').addClass('text-violet-600 hover:text-violet-700');

                    // Add classes to the next tab's link
                    nextLink.find('.tab-icon').removeClass('border-gray-600 bg-gray-600 hover:bg-gray-700').addClass('border-violet-600 bg-violet-600 hover:bg-violet-700');
                    nextLink.find('.tab-text').removeClass('text-gray-600 hover:text-gray-700').addClass('text-violet-600 hover:text-violet-700');
                }
            }
        }


        $(document).ready(function() {
            // Event handler for clicking on the "Previous" button/link
            $('.prev-tab-btn').off('click').on('click', function(e) {
                
                e.preventDefault(); // Prevent default link behavior
                switchTab(this, 'prev'); // Call switchTab function with 'prev' direction
            });

            // Event handler for clicking on the "Next" button/link
            $('.next-tab-btn').off('click').on('click', function(e) {
                e.preventDefault(); // Prevent default link behavior
                switchTab(this, 'next'); // Call switchTab function with 'next' direction
            });
        });
    </script>
@endif
