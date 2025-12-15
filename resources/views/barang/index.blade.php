@include('layout.header')

<div class="container mt-4">
    
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card">
        <div class="card-body">
            <h4>Daftar Barang</h4>

            <a href="{{ route('barang.create') }}"
                class="btn btn-primary mb-3"
                style="float: right;">
                Tambah Barang
            </a>

            <table id="barangTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th width="180px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barang as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->total_stock }}</td>
                        <td>
                            <button class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#stockInModal{{ $item->id }}">
                                Stock IN
                            </button>

                            <button class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#stockOutModal{{ $item->id }}">
                                Stock OUT
                            </button>

                            <button class="btn btn-outline-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal{{ $item->id }}">
                                Remove
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach($barang as $item)
    <div class="modal fade" id="stockInModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('stock.in.store', $item->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Stock IN for {{ $item->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <label>Quantity IN:</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Add IN</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    @foreach($barang as $item)
    <div class="modal fade" id="stockOutModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('stock.out.store', $item->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Stock OUT for {{ $item->nama }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <label>Quantity OUT:</label>
                        <input type="number" name="quantity" class="form-control" required>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-danger">Remove OUT</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    @foreach($barang as $item)
    <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title text-danger">Delete Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p>
                        Are you sure you want to delete
                        <strong>{{ $item->nama }}</strong>?
                    </p>
                    <small class="text-muted">
                        This will also delete all stock history (IN & OUT).
                    </small>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <form action="{{ route('barang.destroy', $item->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">
                            Yes, Delete
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @endforeach

    <script>
        $(document).ready(function() {
            $('#barangTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [5, 10, 15, 25, 50],
                "ordering": true
            });
        });
    </script>

</div>
</div>
</div>

@include('layout.footer')