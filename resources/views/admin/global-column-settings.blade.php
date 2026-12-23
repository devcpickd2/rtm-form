@extends('layouts.app')
@section('content')
    <div class="container-fluid py-3">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h4 class="mb-1"><i class="bi bi-sliders me-2"></i>Pengaturan Kolom Index</h4><small
                    class="text-muted">Pengaturan berlaku global untuk seluruh pengguna.</small>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end mb-3">
                    <div class="col-md-5"><label class="form-label fw-semibold">Pilih Menu</label><select id="globalModule"
                            class="form-select">
                            <option value="">-- Pilih Menu --</option>
                            @foreach ($modules as $key => $label)
                                <option value="{{ $key }}">{{ $label }}</option>
                            @endforeach
                        </select></div>
                    <div class="col-md-7">
                        <div class="alert alert-info mb-0 py-2">Kolom akan terdaftar otomatis ketika halaman Index menu
                            dibuka. Setelah itu Admin dapat mengatur tampil/sembunyi.</div>
                    </div>
                </div>
                <div id="columnSettingsArea" class="table-responsive">
                    <div class="text-muted py-4 text-center">Pilih menu untuk melihat pengaturan kolom.</div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-3"><button type="button" id="showAllColumns"
                        class="btn btn-outline-secondary">Tampilkan Semua</button><button type="button"
                        id="saveGlobalColumns" class="btn btn-primary" disabled><i class="bi bi-save me-1"></i>Simpan
                        Pengaturan</button></div>
                <div id="columnSaveMessage" class="mt-3"></div>
            </div>
        </div>
    </div>
    <script>
        (() => {
            const select = document.getElementById('globalModule'),
                area = document.getElementById('columnSettingsArea'),
                save = document.getElementById('saveGlobalColumns');
            let current = [];
            const esc = s => String(s).replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            } [c]));
            select.addEventListener('change', async () => {
                const module = select.value;
                current = [];
                save.disabled = !module;
                if (!module) {
                    area.innerHTML = 'Pilih menu.';
                    return;
                }
                area.innerHTML = '<div class="text-center py-3">Memuat...</div>';
                try {
                    const r = await fetch(
                        `{{ route('global-columns.get') }}?module=${encodeURIComponent(module)}`);
                    current = await r.json();
                    if (!current.length) {
                        area.innerHTML =
                            '<div class="alert alert-warning">Kolom belum terdaftar. Buka halaman Index menu ini terlebih dahulu, lalu kembali ke halaman pengaturan.</div>';
                        return;
                    }
                    render();
                } catch (e) {
                    area.innerHTML = '<div class="alert alert-danger">Gagal memuat konfigurasi.</div>';
                }
            });

            function render() {
                area.innerHTML =
                    `<table class="table table-bordered align-middle"><thead class="table-light"><tr><th style="width:80px">Tampil</th><th>Nama Kolom</th><th style="width:120px">Urutan</th></tr></thead><tbody>${current.map((c,i)=>`<tr><td class="text-center"><input class="form-check-input vis" type="checkbox" data-i="${i}" ${c.is_visible?'checked':''}></td><td>${esc(c.column_label)}</td><td><input class="form-control form-control-sm order" type="number" min="0" data-i="${i}" value="${c.sort_order??i}"></td></tr>`).join('')}</tbody></table>`;
                area.querySelectorAll('.vis').forEach(x => x.onchange = () => current[+x.dataset.i].is_visible = x
                    .checked);
                area.querySelectorAll('.order').forEach(x => x.onchange = () => current[+x.dataset.i].sort_order = +x
                    .value);
            }
            document.getElementById('showAllColumns').onclick = () => {
                current.forEach(c => c.is_visible = true);
                if (current.length) render();
            };
            save.onclick = async () => {
                const columns = current.map((c, i) => ({
                    column_key: c.column_key,
                    column_label: c.column_label,
                    is_visible: !!c.is_visible,
                    sort_order: Number(c.sort_order ?? i)
                }));
                const r = await fetch(`{{ route('global-columns.save') }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        module: select.value,
                        columns
                    })
                });
                const d = await r.json();
                document.getElementById('columnSaveMessage').innerHTML =
                    `<div class="alert alert-${r.ok?'success':'danger'}">${esc(d.message??'Gagal menyimpan')}</div>`;
            };
        })();
    </script>
@endsection
