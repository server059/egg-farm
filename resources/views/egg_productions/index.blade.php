@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Produksi Telur - Input Cepat</h2>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    <form action="{{ route('egg-productions.store') }}" method="POST" class="mb-4">
        @csrf
        <div class="row g-2">
            <div class="col-md-2"><label>Tanggal</label><input type="date" name="date" value="{{ old('date', date('Y-m-d')) }}" class="form-control"></div>
            <div class="col-md-3"><label>Baris</label>
                <select id="barn_select" class="form-control">
                    <option value="">-- pilih baris --</option>
                    @foreach($barns as $barn)
                        <option value="{{ $barn->id }}">{{ $barn->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2"><label>Line</label>
                <select name="line_id" id="line_select" class="form-control"><option value="">-- pilih line --</option></select>
            </div>
            <div class="col-md-2"><label>Telur</label><input type="number" name="eggs_collected" class="form-control" min="0"></div>
            <div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary w-100">Simpan</button></div>
        </div>
    </form>

    <h4>Produksi Hari Ini</h4>
    <table class="table table-sm">
        <thead><tr><th>Baris</th><th>Line</th><th>Telur</th><th>Input By</th></tr></thead>
        <tbody>
        @foreach($productions as $p)
            <tr>
                <td>{{ $p->line->barn->name ?? '-' }}</td>
                <td>{{ $p->line->name ?? '-' }}</td>
                <td>{{ $p->eggs_collected }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<script>
document.getElementById('barn_select').addEventListener('change', function(){
    const barnId = this.value;
    const sel = document.getElementById('line_select');
    sel.innerHTML = '<option value="">-- pilih line --</option>';
    if(!barnId) return;
    fetch('/api/lines?barn_id=' + barnId, {headers: {'Accept': 'application/json'}})
        .then(r=>r.json()).then(data=>{
            data.forEach(l=> {
                const opt = document.createElement('option');
                opt.value = l.id;
                opt.text = l.name;
                sel.appendChild(opt);
            });
        });
});
</script>
@endsection
