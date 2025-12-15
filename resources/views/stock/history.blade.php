@include('layout.header')

<div class="container mt-4">
    <div class="card">
        <div class="card-body">

            <h4 class="mb-3">Stock Movement History</h4>

            <table id="barangTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Tipe</th>
                        <th>Quantity</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($history as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->barang->nama }}</td>

                        <td>
                            @if ($item->type === 'IN')
                            <span class="badge bg-success">IN</span>
                            @else
                            <span class="badge bg-danger">OUT</span>
                            @endif
                        </td>

                        <td>{{ $item->quantity }}</td>

                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

<script>
        $(document).ready(function() {
            $('#barangTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [5, 10, 15, 25, 50],
                "ordering": true
            });
        });
    </script>

@include('layout.footer')