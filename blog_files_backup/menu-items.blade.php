<x-menu.item label="Dashboard" :link="route('home')" icon="ri-dashboard-line"/>

@if(in_array(auth()->user()->role->key, ['admin']))
	<x-menu.item label="Admins" :link="route('accounts.admin')" icon="ri-group-line"/>
	<x-menu.item label="Patients" :link="route('accounts.patient')" icon="ri-group-line"/>
	<x-menu.group label="Medications" icon="ri-medicine-bottle-line">
		<x-menu.item label="Treatments" :link="route('treatments.index')" icon="ri-stethoscope-line"/>
		<x-menu.item label="Medications" :link="route('medications.index')" icon="bi bi-capsule stat-icon"/>
		<x-menu.item label="Doses" :link="route('doses.index')" icon="ri-ruler-line"/>
		<x-menu.item label="Usage Frequencies" :link="route('usageFrequencies.index')" icon="ri-time-line"/>
		<x-menu.item label="Supply Options" :link="route('supplyOptions.index')" icon="ri-truck-line"/>
	</x-menu.group>
	<x-menu.item label="Blogs" :link="route('blogs.index')" icon="ri-article-line"/>
@endif

<x-menu.group label="Orders" icon="ri-briefcase-3-line">
	<x-menu.item label="All Orders" :link="route('order')" icon="ri-briefcase-3-line"/>
	<x-menu.item label="Active Orders" :link="route('active.order')" icon="ri-briefcase-3-line"/>
	<x-menu.item label="Pending Orders" :link="route('order.pending')" icon="ri-briefcase-3-line"/>
	<x-menu.item label="Cancelled Orders" :link="route('order.cancelled')" icon="ri-briefcase-3-line"/>
</x-menu.group>

<x-menu.item label="Chats" :link="route('chats.view')" icon="ri-message-3-line"/>

@if(in_array(auth()->user()->role->key, ['admin']))
	<x-menu.item label="Transactions" :link="route('transaction')" icon="ri-file-list-line"/>
	<x-menu.group label="Webhooks" icon="ri-git-repository-line">
			<x-menu.group label="MD Integrations" icon="ri-stethoscope-line">
				<x-webhook provider="mdi" />
			</x-menu.group>
			{{-- <x-menu.group label="Stripe" icon="ri-webhook-line">
					<x-webhook provider="stripe" />
			</x-menu.group> --}}
			<x-menu.group label="Custom Webhooks" icon="ri-stethoscope-line">
				<x-webhook provider="custom_webhook" />
			</x-menu.group>
	</x-menu.group>
	
	<!-- <x-menu.item label="Email Service Handling" :link="route('email-service-handling')" icon="ri-file-list-line"/> -->

	<x-menu.item label="App Settings" :link="route('appSettings.index')" icon="ri-settings-3-line"/>
@endif


<script>
	document.addEventListener('DOMContentLoaded', function() {
		const activeMenuItem = document.querySelector('.menu-link.active');

		// Check if the active menu item exists and if it has a collapsible parent
		if (activeMenuItem && activeMenuItem.parentElement.parentElement.parentElement.classList.contains('collapse')) {
			const collapseElement = activeMenuItem.parentElement.parentElement.parentElement;

			// Check if the collapse element is not already collapsed
			if (!collapseElement.classList.contains('show')) {
				// Use Bootstrap's collapse() method to toggle the collapse state
				new bootstrap.Collapse(collapseElement);
			}
		}
	});
</script>