<section class="container py-5">
	<div class="row justify-content-center">
		<div class="col-lg-8">
			<h1 class="mb-3">Hubungi Kami</h1>
			<p class="text-muted mb-4">Ada pertanyaan atau membutuhkan bantuan? Silakan kirim pesan kepada kami melalui formulir berikut.</p>

			@if (session('success'))
				<div class="alert alert-success" role="alert">{{ session('success') }}</div>
			@endif

			<form action="{{ url('/kontak/hubungi') }}" method="POST">
				@csrf
				<div class="mb-3">
					<label for="nama" class="form-label">Nama</label>
					<input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
					@error('nama') <div class="text-danger mt-1">{{ $message }}</div> @enderror
				</div>
				<div class="mb-3">
					<label for="email" class="form-label">Email</label>
					<input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
					@error('email') <div class="text-danger mt-1">{{ $message }}</div> @enderror
				</div>
				<div class="mb-3">
					<label for="pesan" class="form-label">Pesan</label>
					<textarea class="form-control" id="pesan" name="pesan" rows="5" required>{{ old('pesan') }}</textarea>
					@error('pesan') <div class="text-danger mt-1">{{ $message }}</div> @enderror
				</div>
				<button type="submit" class="btn btn-primary">Kirim Pesan</button>
			</form>
		</div>
	</div>
</section>