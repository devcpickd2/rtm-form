
@php
    $bulkModalId = 'multipleVerificationModal-' . $module;
    $moduleLabel = $label ?? ucwords(str_replace('_', ' ', $module));
@endphp

@if (auth()->check() && in_array((int) auth()->user()->type_user, [0, 2, 8], true))

    {{-- TOMBOL: TETAP SEPERTI SEBELUMNYA --}}
    <button
        type="button"
        id="{{ $bulkModalId }}Trigger"
        class="btn btn-primary fw-semibold shadow-sm header-btn mr-1 d-none"
        data-bs-toggle="modal"
        data-bs-target="#{{ $bulkModalId }}">
        <i class="fas fa-calendar-check me-1"></i>
        Multiple Verification
    </button>

    {{-- MODAL MULTIPLE VERIFICATION --}}
    <div class="modal fade bulk-verification-modal"
        id="{{ $bulkModalId }}"
        tabindex="-1"
        aria-labelledby="{{ $bulkModalId }}Label"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

                {{-- HEADER --}}
                <div class="modal-header border-0 px-4 py-3 bg-danger-gradient">
                    <div>
                        <h5 class="modal-title text-white fw-bold mb-1"
                            id="{{ $bulkModalId }}Label">
                            <i class="bi bi-calendar-check me-2"></i>
                            Multiple Verification
                        </h5>

                        <small class="text-white-50">
                            Verifikasi seluruh data {{ strtolower($moduleLabel) }} sekaligus
                        </small>
                    </div>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    </button>
                </div>

                {{-- FORM --}}
                <form method="POST"
                    action="{{ route($module . '.verification.bulk') }}"
                    id="{{ $bulkModalId }}Form">

                    @csrf
                    @method('PUT')

                    <div class="modal-body px-4 py-4">

                        {{-- INFORMASI --}}
                        <div class="alert alert-light border rounded-3 mb-4">
                            <div class="d-flex align-items-start">
                                <i class="bi bi-info-circle-fill text-primary me-2 mt-1"></i>

                                <div class="small">
                                    Pilih rentang tanggal dan status verifikasi.
                                    Semua data yang berada dalam rentang tersebut
                                    akan diproses sekaligus.
                                </div>
                            </div>
                        </div>

                        {{-- RENTANG TANGGAL --}}
                        <div class="row g-3 mb-4">

                            <div class="col-md-6">
                                <label for="{{ $bulkModalId }}-start"
                                    class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-1 text-danger"></i>
                                    Tanggal Mulai
                                </label>

                                <input type="date"
                                    name="date_start"
                                    id="{{ $bulkModalId }}-start"
                                    class="form-control form-control-lg"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="{{ $bulkModalId }}-end"
                                    class="form-label fw-semibold">
                                    <i class="bi bi-calendar-event me-1 text-danger"></i>
                                    Tanggal Sampai
                                </label>

                                <input type="date"
                                    name="date_end"
                                    id="{{ $bulkModalId }}-end"
                                    class="form-control form-control-lg"
                                    required>
                            </div>

                        </div>

                        {{-- STATUS VERIFIKASI --}}
                        <div class="mb-2">
                            <label for="{{ $bulkModalId }}-status"
                                class="form-label fw-semibold mb-2">
                                <i class="bi bi-shield-check me-1 text-danger"></i>
                                Status Verifikasi
                            </label>

                            <select name="status_spv"
                                id="{{ $bulkModalId }}-status"
                                class="form-select form-select-lg glass-select"
                                required>

                                <option value="" selected disabled>
                                    -- Pilih Status Verifikasi --
                                </option>

                                <option value="1">
                                    ✓ Verified — Disetujui
                                </option>

                                <option value="2">
                                    ✕ Revision — Perlu Perbaikan
                                </option>

                            </select>
                        </div>

                    </div>

                    {{-- FOOTER --}}
                    <div class="modal-footer border-0 bg-light px-4 py-3">

                        <button type="button"
                            class="btn btn-outline-secondary px-4"
                            data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>
                            Batal
                        </button>

                        <button type="submit"
                            class="btn btn-danger fw-semibold px-4"
                            id="{{ $bulkModalId }}Submit">
                            <i class="bi bi-check-circle me-1"></i>
                            Verifikasi
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- CSS MODAL --}}
    <style>
        .bulk-verification-modal .bg-danger-gradient {
            background: linear-gradient(135deg, #dc3545, #a71d2a);
        }

        .bulk-verification-modal .modal-content {
            animation: bulkModalVerificationShow 0.2s ease-out;
        }

        .bulk-verification-modal .form-control,
        .bulk-verification-modal .form-select {
            border: 1px solid #dee2e6;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .bulk-verification-modal .form-control:focus,
        .bulk-verification-modal .form-select:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.12);
        }

        .bulk-verification-modal .form-label {
            font-size: 0.9rem;
            color: #343a40;
        }

        .bulk-verification-modal .alert {
            background: #f8f9fa;
            color: #343a40;
        }

        .bulk-verification-modal .btn {
            border-radius: 9px;
        }

        /* Glass dropdown */
        .bulk-verification-modal .glass-select {
            height: 56px;
            padding: 0 18px;
            background: rgba(255, 255, 255, 0.55) !important;
            border: 1px solid rgba(255, 255, 255, 0.8) !important;
            border-radius: 14px;
            color: #343a40 !important;
            font-size: 15px;
            font-weight: 600;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow:
                0 8px 25px rgba(0, 0, 0, 0.08),
                inset 0 1px 1px rgba(255, 255, 255, 0.8);
            transition: all 0.25s ease;
        }

        .bulk-verification-modal .glass-select:hover {
            background: rgba(255, 255, 255, 0.7) !important;
            border-color: rgba(220, 53, 69, 0.45) !important;
            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.12),
                0 0 0 3px rgba(220, 53, 69, 0.05);
        }

        .bulk-verification-modal .glass-select:focus {
            background: rgba(255, 255, 255, 0.75) !important;
            border-color: #dc3545 !important;
            box-shadow:
                0 0 0 4px rgba(220, 53, 69, 0.12),
                0 10px 30px rgba(0, 0, 0, 0.12);
            outline: none;
        }

        .bulk-verification-modal .glass-select option {
            background: #ffffff;
            color: #343a40;
            font-weight: 600;
        }

        .bulk-verification-modal .glass-select option[value="1"] {
            color: #198754;
        }

        .bulk-verification-modal .glass-select option[value="2"] {
            color: #dc3545;
        }

        @keyframes bulkModalVerificationShow {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>

    {{-- JAVASCRIPT PENEMPATAN TOMBOL: TETAP --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const trigger = document.getElementById(@json($bulkModalId . 'Trigger'));
            if (!trigger) return;

            const header = document.querySelector(
                '.card .card-body > .d-flex.justify-content-between.align-items-center.mb-4'
            );

            const actionGroup = header ? header.lastElementChild : null;

            if (actionGroup) {
                const recycleButton = actionGroup.querySelector('a[href*="recyclebin"]');

                if (recycleButton) {
                    actionGroup.insertBefore(trigger, recycleButton);
                } else {
                    actionGroup.appendChild(trigger);
                }

                trigger.classList.remove('d-none');
            }
        });
    </script>

@endif
