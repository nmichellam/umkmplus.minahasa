<x-sidebar />

<!-- Layout container -->
<div class="layout-page">
  <!-- Navbar -->
  <x-navbar :url="1" :id="1" />


  <!-- / Navbar -->

  <!-- Content wrapper -->
  <div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl  container-p-y">
      @if(session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
      @endif
      <div class="card">
        
        <h5 class="card-header">Data Pengguna</h5>
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Upload Data</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
              <?php $no = 0; ?>
              @foreach($userList as $data)
              <?php $no++; ?>
              <tr>
                <td>{{$no}}</td>
                <td><i class="fab fa-angular fa-lg text-danger me-3"></i> <strong>{{ $data->name }}</strong></td>
                <td>{{ $data->email }}</td>
                <td>
                  @if ($data->Nama_umkm)
                    <span style="color: green">Uploaded</span>
                  @else
                    <span style="color: orange">Waiting</span> 
                  @endif
                </td>
                <td>{{ $data->status }}</td>
                <td>
                  <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                      <i class="bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu">

                      <a class="dropdown-item" href="{{ route('umkm.show',['umkm' => $data->id]) }}">
                        <i class="bx bx-edit-alt me-1"></i> Detail
                      </a>

                      @if ($data->status == 'Inactive')
                        
                        <!-- ProdukDelete -->
                        <button class="dropdown-item"
                          onclick="confirmDeleteProduct({{ $data->id }})">
                          <i class=" bx bx-pen me-1"></i> Approve
                        </button>
                        <form id="deleteFormP-{{ $data->id }}"
                          action="{{ route('user-approve', ['id' => $data->id]) }}"
                          method="POST"
                          style="display:none;">
                          @csrf
                          @method('PUT')
                        </form>
                        <!-- PR -->
                      @endif

                    </div>
                  </div>

                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

    </div>

    <div class="content-backdrop fade"></div>
  </div>
  <!-- Content wrapper -->
</div>
<!-- / Layout page -->
</div>

<!-- Overlay -->
<div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->
  <script>
    function confirmDeleteProduct(userId) {
      Swal.fire({
        title: 'Yakin ingin dilanjutkan?',
        text: "Pengguna akan memiliki akses fitur penjualan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, aprrove!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('deleteFormP-' + userId).submit();
        }
      });
    }
  </script>

<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->
<script src="../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../assets/vendor/libs/popper/popper.js"></script>
<script src="../assets/vendor/js/bootstrap.js"></script>
<script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

<script src="../assets/vendor/js/menu.js"></script>
<!-- endbuild -->

<!-- Vendors JS -->
<script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

<!-- Main JS -->
<script src="../assets/js/main.js"></script>

<!-- Page JS -->
<script src="../assets/js/dashboards-analytics.js"></script>

<!-- Place this tag in your head or just before your close body tag. -->
<script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>