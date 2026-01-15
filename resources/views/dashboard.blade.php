@extends('layouts.master')

@section('title', 'Dashboard')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      background-color: #f8f9fa;
    }
    .card-custom {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
      transition: transform 0.2s ease;
    }
    .card-custom:hover {
      transform: translateY(-5px);
    }
    .card-header {
      background-color: #fff;
      border-bottom: none;
      font-weight: 600;
    }
    .table th {
      font-weight: 500;
    }
    .stat-icon {
      font-size: 2rem;
      opacity: 0.7;
    }
    .fade-in {
      animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
@endsection

@section('content')
  <div class="container-fluid p-4 fade-in">
    <h4 class="text-2xl font-semibold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Dashboard</h4>

    @if(in_array(auth()->user()->role->key, ['admin']))
      <!-- Stats -->
      <div class="row g-4 mb-4">
        <div class="col-md-3">
          <div class="card card-custom p-3 text-white bg-primary">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Total Patients</h6>
                <h3 class="mb-0">{{ $totalPatients }}</h3>
              </div>
              <i class="bi bi-person-circle stat-icon"></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card card-custom p-3 text-white bg-success">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Total Orders</h6>
                <h3 class="mb-0">{{ $totalOrders }}</h3>
              </div>
              <i class="bi bi-bag-check stat-icon"></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card card-custom p-3 text-white bg-warning">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Medicines</h6>
                <h3 class="mb-0">{{ $totalMedications }}</h3>
              </div>
              <i class="bi bi-capsule stat-icon"></i>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="card card-custom p-3 text-white bg-danger">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-1">Total Revenue</h6>
                <h3 class="mb-0">${{ $totalRevenue }}</h3>
              </div>
              <i class="bi bi-currency-dollar stat-icon"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Charts -->
      <div class="row g-4 mb-4">
        <div class="col-lg-6">
          <div class="card card-custom">
            <div class="card-header">Order Trends</div>
            <div class="card-body">
              <canvas id="ordersChart" height="200"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card card-custom">
            <div class="card-header">Medicine Inventory</div>
            <div class="card-body">
              <canvas id="inventoryChart" height="200"></canvas>
            </div>
          </div>
        </div>
      </div>
    @endif
      <!-- Data Tables -->
      <div class="{{ in_array(auth()->user()->role->key, ['admin']) ? 'row g-4' : 'row g-12' }}">
        <div class="{{ in_array(auth()->user()->role->key, ['admin']) ? 'col-lg-6' : 'col-lg-12' }}">
          <div class="card card-custom">
            <div class="card-header">Recent Orders</div>
            <div class="card-body table-responsive">
              <table class="table table-striped align-middle">
                <thead>
                  <tr>
                    <th>Order #</th>
                    <th>Patient</th>
                    <th>Medicine</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($mostRecentOrders as $mostRecentOrder)
                    <tr>
                      <td>#{{ $mostRecentOrder->order_no }}</td>
                      <td>{{ $mostRecentOrder->user->first_name . ' ' . $mostRecentOrder->user->last_name }}</td>
                      <td>{{ $mostRecentOrder->orderDetails[0]->medication->name }}</td>
                      <td>
                        @if (strtolower($mostRecentOrder->order_status) === 'delivered')
                          <span class="badge bg-success">Delivered</span>
                        @elseif (strtolower($mostRecentOrder->order_status) === 'pending')
                          <span class="badge bg-warning">Pending</span>
                        @else
                          <span class="badge bg-danger">Cancelled</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>

        @if(in_array(auth()->user()->role->key, ['admin']))
          <div class="col-lg-6">
            <div class="card card-custom">
              <div class="card-header">New Patients</div>
              <div class="card-body table-responsive">
                <table class="table table-striped align-middle">
                  <thead>
                    <tr>
                      <th>Patient</th>
                      <th>Email</th>
                      <th>Registered On</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($mostRecentPatients as $mostRecentPatient)
                      <tr>
                        <td>{{ $mostRecentPatient->first_name . ' ' . $mostRecentPatient->last_name }}</td>
                        <td>{{ $mostRecentPatient->email }}</td>
                        <td>{{ date('Y-m-d', strtotime($mostRecentPatient->created_at)) }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="card card-custom">
              <div class="card-header">New Medicines</div>
              <div class="card-body table-responsive">
                <table class="table table-striped align-middle">
                  <thead>
                    <tr>
                      <th>Name</th>
                      <th>Variant</th>
                      <th>Grammage</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($mostRecentMedicines as $mostRecentMedicine)
                      <tr>
                        <td>{{ $mostRecentMedicine->name }}</td>
                        <td>{{ $mostRecentMedicine->generic_form }}</td>
                        <td>{{ $mostRecentMedicine->doses[0]->dose_title ?? "" }}</td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        @endif
      </div>
  </div>	
@endsection

@section('script')
  @if(in_array(auth()->user()->role->key, ['admin']))
    <script>
      const ordersCtx = document.getElementById('ordersChart').getContext('2d');

      const orderTrends = @json($ordersTrends);

      new Chart(ordersCtx, {
        type: 'line',
        data: {
          labels: orderTrends.map(data => data.date),
          datasets: [{
            label: 'Orders',
            data: orderTrends.map(data => data.count),
            backgroundColor: 'rgba(13,110,253,0.1)',
            borderColor: '#0d6efd',
            fill: true,
            tension: 0.4,
            pointRadius: 4
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } },
          scales: {
            y: {
              ticks: {
                stepSize: 1,
                callback: function(value) {
                  return Number.isInteger(value) ? value : '';
                }
              },
              beginAtZero: true
            }
          }
        }
      });

      const inventoryCtx = document.getElementById('inventoryChart').getContext('2d');

      const treatments = @json($treatments);
      
      new Chart(inventoryCtx, {
        type: 'bar',
        data: {
          labels: treatments.map(data => data.name),
          datasets: [{
            label: 'Stock',
            data: treatments.map(data => data.medicines_count),
            backgroundColor: ['#198754', '#ffc107', '#0dcaf0', '#dc3545']
          }]
        },
        options: {
          responsive: true,
          plugins: { legend: { display: false } }
        }
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  @endif
@endsection