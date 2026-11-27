// app/Http/Controllers/BiodataController.php
public function index()
{
    $biodata = Biodata::first();
    return view('welcome-biodata', compact('biodata'));
}

public function edit()
{
    $biodata = Biodata::firstOrCreate([], [
        'welcome_message' => 'Selamat datang di halaman biodata saya!',
        'full_name' => 'Nama Lengkap',
        'role_or_class' => 'Role / Kelas',
        'bio' => 'Deskripsi singkat diri.',
        'contact' => '-',
    ]);

    return view('admin-biodata', compact('biodata'));
}

public function update(Request $request)
{
    $validated = $request->validate([
        'welcome_message' => 'required|string|max:255',
        'full_name' => 'required|string|max:120',
        'role_or_class' => 'nullable|string|max:120',
        'bio' => 'nullable|string|max:1000',
        'contact' => 'nullable|string|max:120',
    ]);

    $biodata = Biodata::first();
    $biodata->update($validated);

    return redirect('/')->with('success', 'Konten biodata pada root path berhasil diperbarui.');
}
