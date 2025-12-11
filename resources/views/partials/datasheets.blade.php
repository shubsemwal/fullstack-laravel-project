<div class="table-responsive mt-3 position-relative">
    <table class="table table-bordered mb-0">
        <thead class="thead-light">
            <tr>
                <th>Product Name</th>
                <th>Type</th>
                <th>Download</th>
            </tr>
        </thead>
        <tbody>
            @forelse($datasheets as $datasheet)
                <tr>
                    <td>{{ $datasheet->name }}</td>
                    <td>Datasheet</td>
                    <td>
                        <a href="{{ $datasheet->datasheet_url }}" target="_blank" class="text-danger text-decoration-none fw-semibold" download>
                            <i class="fas fa-download ms-1"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No datasheets available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div id="card-loader" class="table-loader d-none">
        <div class="spinner-border custom-color" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3 ajax-pagination" data-type="datasheet">
        {{ $datasheets->appends(['type' => 'datasheet'])->links('partials.pagination') }}
    </div>
</div>
<style>
    .table-loader {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 10;
        padding: 20px;
        border-radius: 10px;
    }
</style>