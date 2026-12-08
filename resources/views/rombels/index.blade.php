@extends('layouts.app')

@section('content')
<div class="card mt-5">
    <h2 class="card-header">Daftar Rombel</h2>
    <div class="card-body">
        @session('success')
            <div class="alert alert-success">{{ $value }}</div>
        @endsession
        @session('error')
            <div class="alert alert-danger">{{ $value }}</div>
        @endsession

           <div class="d-grid gap-2 d-md-flex justify-content-md-end">
          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
  new
</button>
        </div>

<!-- Modal -->
<div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form action="{{ route('rombels.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_rayon" class="form-label"><strong>Rombel:</strong></label>
                <input type="text" id="nama_rayon" name="nama_rombel"
                    value="{{ old('nama_rombel') }}"
                    class="form-control @error('nama_rombel') is-invalid @enderror">
                @error('nama_rombel')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Understood</button>
      </div>
      </form>
    </div>
  </div>
</div>

        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th width="80px">No</th>
                    <th>Rombel</th>
                    <th width="200px">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rombels as $rombel)
                    <tr>
                        <td>{{ ++$i }}</td>
                        <td>{{ $rombel->nama_rombel }}</td>
                        <td>
                            <form action="{{ route('rombels.destroy', $rombel) }}" method="POST">
                                <a class="btn btn-info btn-sm" href="{{ route('rombels.show', $rombel) }}">Show</a>
                                <a class="btn btn-primary btn-sm" href="{{ route('rombels.edit', $rombel) }}">Edit</a>
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center">Data Rombel tidak tersedia</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $rombels->links() }}
    </div>
</div>
@endsection
