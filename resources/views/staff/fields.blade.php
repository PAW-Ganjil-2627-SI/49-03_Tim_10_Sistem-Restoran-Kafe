<div class="row g-3">
    <div class="col-md-6">
        <label for="nama">Nama Pegawai</label>
        <input class="form-control" type="text" id="nama" name="nama" value="{{ old('nama', $staff->nama ?? '') }}" placeholder="Masukkan nama..." required>
    </div>
    <div class="col-md-6">
        <label for="pangkat">Pangkat / Jabatan</label>
        <select class="form-select" id="pangkat" name="pangkat" required>
            @if(!isset($staff))
                <option value="" disabled @selected(!old('pangkat'))>Pilih jabatan</option>
            @endif
            @foreach(['Manager','Chef','Cook Helper','Waiter','Kasir','Barista','Dishwasher'] as $j)
                <option value="{{ $j }}" @selected(old('pangkat', $staff->pangkat ?? '') == $j)>{{ $j }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="telp">No. Telepon</label>
        <input class="form-control" type="tel" id="telp" name="telp" value="{{ old('telp', $staff->telp ?? '') }}" placeholder="Contoh: 081234567890" required>
    </div>
    <div class="col-md-6">
        <label for="daerah">Daerah / Wilayah</label>
        <input class="form-control" type="text" id="daerah" name="daerah" value="{{ old('daerah', $staff->daerah ?? '') }}" placeholder="Contoh: Jakarta Selatan, Bandung" required>
    </div>
    <div class="col-md-6">
        <label for="shift">Shift Kerja</label>
        <select class="form-select" id="shift" name="shift" required>
            @if(!isset($staff))
                <option value="" disabled @selected(!old('shift'))>Pilih shift</option>
            @endif
            @foreach(['Shift Pagi','Shift Siang','Shift Malam'] as $s)
                <option value="{{ $s }}" @selected(old('shift', $staff->shift ?? '') == $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="jam">Jam Kerja</label>
        <input class="form-control" type="text" id="jam" name="jam" value="{{ old('jam', $staff->jam ?? '') }}" placeholder="Contoh: 08.00 - 16.00" required>
    </div>
</div>
