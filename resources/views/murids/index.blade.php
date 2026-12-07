@extends('layouts.app')
@section('content')
<div class="card mt-5">
<h2 class="card-header">Daftar Murid</h2>
<div class="card-body">
  @session('success')
    <div class="alert alert-success" role="alert"> {{ $value }}</div>
  @endsession


  

  <!-- Button trigger modal -->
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
        <form action="{{ route('murids.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="inputNis" class="form-label"><strong>Nis:</strong></label>
            <input
                type="number"
                name="nis"
                class="form-control @error('nis') is-invalid @enderror"
                id="inputNis"
                placeholder="Nis"
            @error('nis')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

         <div class="mb-3">
            <label for="inputNama" class="form-label"><strong>Name:</strong></label>
            <input
                type="text"
                name="nama"
                class="form-control @error('nama') is-invalid @enderror"
                id="inputNama"
                placeholder="Name">
            @error('nama')
                <div class="form-text text-danger">{{ $message }}</div>
            @enderror
        </div>

         <div class="mb-3">
            <label for="inputRombel" class="form-label"><strong>Rombel:</strong></label>
            <select
                name="rombel"
                class="form-control @error('rombel') is-invalid @enderror"
                id="inputRombel">
                <option value="">-- Pilih Rombel --</option>
                @forelse ($rombels as $rombel)
                    <option value="{{ $rombel->nama_rombel }}"
                        {{ old('rombel') == $rombel->nama_rombel ? 'selected' : '' }}>
                        {{ $rombel->nama_rombel }}
                    </option>
                @empty
                    <option value="">Tidak ada rombel tersedia</option>
                @endforelse
            </select>
        </div>

            <div class="mb-3">
                <label for="inputRayon" class="form-label"><strong>Rayon:</strong></label>
                <select
                    name="rayon"
                    class="form-control @error('rayon') is-invalid @enderror"
                    id="inputRayon">
                    <option value="">-- Pilih Rayon --</option>
                @forelse ($rayons as $rayon)
                    <option value="{{ $rayon->nama_rayon }}"
                        {{ old('rayon') == $rayon->nama_rayon ? 'selected' : '' }}>
                        {{ $rayon->nama_rayon }}
                    </option>
                @empty
                    <option value="">Tidak ada rayon tersedia</option>
                @endforelse
                </select>
            </div>

             <div class="mb-3">
                <label for="inputNoTelp" class="form-label"><strong>No Telp:</strong></label>
                <input
                    type="number"
                    name="no_tlp"
                    class="form-control @error('no_tlp') is-invalid @enderror"
                    id="inputNoTelp"
                    placeholder="No Telp"
                @error('no_tlp')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>

             <div class="mb-3">
                <label for="inputAlamat" class="form-label"><strong>Alamat:</strong></label>
                <input
                    type="text"
                    name="alamat"
                    class="form-control @error('alamat') is-invalid @enderror"
                    id="inputAlamat"
                    placeholder="Alamat">
                @error('alamat')
                    <div class="form-text text-danger">{{ $message }}</div>
                @enderror
            </div>
            
           <div class="mb-3">
    <label for="inputJk" class="form-label"><strong>Jenis Kelamin:</strong></label>
    <select
        name="jk"
        class="form-control @error('jk') is-invalid @enderror"
        id="inputJk">
        
        <option value="">-- Pilih Jenis Kelamin --</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
        
       
    </select>
    @error('jk')
        <div class="form-text text-danger">{{ $message }}</div>
    @enderror
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Understood</button>
      </div>
    </form>
    </div>
  </div>
</div>
</div>
</div>
</div>

  <table class="table table-bordered table-striped mt-4">
      <thead>
          <tr>
              <th width="80px">no</th>
        <th>Nis</th>
        <th>Nama</th>
        <th>Rombel</th>
        <th>Rayon</th>
        <th>Alamat</th>
        <th>No Telp</th>
        <th>Jk</th>
        <th width="200px">Action</th>
          </tr>
        <tr>
      <thead>


      <body>
        @forelse ($murids as $murid)
      
        </tr>
            <td>{{ ++$i }}</td>
            <td>{{ $murid->nis }}</td>
            <td>{{ $murid->nama }}</td>
            <td>{{ $murid->rombel }}</td>
            <td>{{ $murid->rayon }}</td>
            <td>{{ $murid->alamat }}</td>
            <td>{{ $murid->no_tlp }}</td>
            <td>{{ $murid->jk }}</td>
            <td>
              <form action="{{route('murids.destroy' ,$murid->id)}}" method="POST">

                <a class="btn btn-info btn-sm" href="{{ route('murids.show' ,$murid->id)}}">Show</a>
                 <i class="fa-solid fa-edit"></i>
                <a class="btn btn-primary btn-sm" href="{{ route('murids.edit' ,$murid->id)}}">Edit</a>
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center">Data tidak ditemukan</td>
          </tr>
        @endforelse
      </tbody>
    </table>
    
    {{ $murids->links() }}
  </div>
</div>
@endsection