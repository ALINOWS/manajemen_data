<form class="student-form" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->any())
        <div class="form-errors" role="alert">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <span>Beberapa kolom belum valid. Pesan kesalahan ditampilkan di bawah kolom terkait.</span>
        </div>
    @endif

    <div class="form-section-title">
        <span class="section-number">01</span>
        <div>
            <h2>Identitas siswa</h2>
            <p>Informasi dasar untuk mengenali siswa.</p>
        </div>
    </div>

    <div class="form-grid">
        <div class="field">
            <label for="nis">Nomor induk siswa <span>*</span></label>
            <input id="nis" name="nis" type="text" value="{{ old('nis', $student->nis) }}" maxlength="30" autocomplete="off" required>
            @error('nis')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label for="name">Nama lengkap <span>*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $student->name) }}" maxlength="150" autocomplete="name" required>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label for="gender">Jenis kelamin <span>*</span></label>
            <select id="gender" name="gender" required>
                <option value="">Pilih jenis kelamin</option>
                <option value="Laki-laki" @selected(old('gender', $student->gender) === 'Laki-laki')>Laki-laki</option>
                <option value="Perempuan" @selected(old('gender', $student->gender) === 'Perempuan')>Perempuan</option>
            </select>
            @error('gender')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label for="birth_place">Tempat lahir <span>*</span></label>
            <input id="birth_place" name="birth_place" type="text" value="{{ old('birth_place', $student->birth_place) }}" maxlength="100" required>
            @error('birth_place')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label for="birth_date">Tanggal lahir <span>*</span></label>
            <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" required>
            @error('birth_date')<p class="field-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="form-section-title contact-section">
        <span class="section-number">02</span>
        <div>
            <h2>Kontak dan alamat</h2>
            <p>Informasi yang dapat digunakan untuk menghubungi siswa.</p>
        </div>
    </div>

    <div class="form-grid">
        <div class="field">
            <label for="phone">Nomor telepon <span>*</span></label>
            <input id="phone" name="phone" type="tel" value="{{ old('phone', $student->phone) }}" maxlength="30" autocomplete="tel" required>
            @error('phone')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field">
            <label for="email">Email <span>*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" maxlength="255" autocomplete="email" required>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="field field-full">
            <label for="address">Alamat lengkap <span>*</span></label>
            <textarea id="address" name="address" rows="3" maxlength="1000" autocomplete="street-address" required>{{ old('address', $student->address) }}</textarea>
            @error('address')<p class="field-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="form-actions">
        <a class="button button-secondary" href="{{ $student->exists ? route('students.show', $student) : route('students.index') }}">Batal</a>
        <button class="button button-primary" type="submit">{{ $submitLabel }}</button>
    </div>
</form>
