@php
    $t = fn (string $k, array $r = []): string => \RossiniPaolo\VisualBuilder\Services\LangHelper::t($k, $r);
@endphp
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="mb-1 fw-bold">{{ $t('admin.title') }} <span class="badge bg-primary ms-1">v1.1</span></h4>
            <p class="text-muted mb-0">{{ $t('admin.active_theme') }}: <strong>{{ $themeName }}</strong> (<code>{{ $themeCode }}</code>)</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group" aria-label="UI Language">
                @foreach($uiLocales as $lCode => $lName)
                    <a href="{{ $layoutsUrl }}?ui_lang={{ $lCode }}" class="btn {{ $uiLocale === $lCode ? 'btn-dark' : 'btn-outline-secondary' }}">
                        {{ strtoupper($lCode) }}
                    </a>
                @endforeach
            </div>
            <a href="{{ $studioBaseUrl }}?type=global_styles&code=global_styles&ui_lang={{ $uiLocale }}" class="btn btn-outline-primary">
                <i class="fa fa-palette me-1"></i> {{ $t('admin.btn_global_styles') }}
            </a>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#vbNewPageModal">
                <i class="fa fa-plus me-1"></i> {{ $t('admin.btn_new_page') }}
            </button>
        </div>
    </div>

    {{-- Global Theme Parts --}}
    <div class="row g-3 mb-4">
        @php
            $slots = [
                [
                    'type' => 'global_styles',
                    'code' => 'global_styles',
                    'title' => $t('admin.slot_global_styles_title'),
                    'desc' => $t('admin.slot_global_styles_desc'),
                    'icon' => 'fa-palette',
                ],
                [
                    'type' => 'header',
                    'code' => 'header',
                    'title' => $t('admin.slot_header_title'),
                    'desc' => $t('admin.slot_header_desc'),
                    'icon' => 'fa-window-maximize',
                ],
                [
                    'type' => 'footer',
                    'code' => 'footer',
                    'title' => $t('admin.slot_footer_title'),
                    'desc' => $t('admin.slot_footer_desc'),
                    'icon' => 'fa-columns',
                ],
            ];
        @endphp
        @foreach($slots as $slot)
            @php $saved = $savedByKey[$slot['type'].':'.$slot['code']] ?? null; @endphp
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="fw-semibold fs-6"><i class="fa {{ $slot['icon'] }} text-primary me-2"></i>{{ $slot['title'] }}</span>
                            <div class="form-check form-switch m-0">
                                <input
                                    class="form-check-input vb-toggle-switch"
                                    type="checkbox"
                                    data-type="{{ $slot['type'] }}"
                                    data-code="{{ $slot['code'] }}"
                                    {{ $saved && $saved->status ? 'checked' : '' }}
                                    title="{{ $t('admin.toggle_title') }}"
                                >
                            </div>
                        </div>
                        <p class="text-muted small flex-grow-1 mb-3">{{ $slot['desc'] }}</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="badge {{ $saved && $saved->status ? 'bg-success' : 'bg-secondary' }} vb-status-badge">
                                {{ $saved && $saved->status ? $t('admin.status_active_site') : $t('admin.status_theme_default') }}
                            </span>
                            <a href="{{ $studioBaseUrl }}?type={{ $slot['type'] }}&code={{ $slot['code'] }}&ui_lang={{ $uiLocale }}" class="btn btn-sm btn-primary">
                                <i class="fa fa-magic me-1"></i> {{ $t('admin.btn_edit') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Custom Landing Pages --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-semibold"><i class="fa fa-file-alt text-primary me-2"></i>{{ $t('admin.custom_pages_title') }}</h5>
            <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#vbNewPageModal">
                <i class="fa fa-plus me-1"></i> {{ $t('admin.btn_create_page') }}
            </button>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ $t('admin.col_title') }}</th>
                        <th>{{ $t('admin.col_public_url') }}</th>
                        <th>{{ $t('admin.col_status') }}</th>
                        <th class="text-end">{{ $t('admin.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customPages as $cp)
                        <tr>
                            <td class="fw-medium">{{ $cp->title }}</td>
                            <td>
                                <a href="{{ url($cp->slug) }}" target="_blank" class="text-decoration-none">
                                    <code>/{{ $cp->slug }}</code> <i class="fa fa-external-link-alt small ms-1"></i>
                                </a>
                            </td>
                            <td>
                                <div class="form-check form-switch m-0">
                                    <input
                                        class="form-check-input vb-toggle-switch"
                                        type="checkbox"
                                        data-type="custom_page"
                                        data-code="{{ $cp->target_code }}"
                                        {{ $cp->status ? 'checked' : '' }}
                                    >
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ $studioBaseUrl }}?type=custom_page&code={{ urlencode($cp->target_code) }}&ui_lang={{ $uiLocale }}" class="btn btn-sm btn-primary me-1">
                                    <i class="fa fa-magic me-1"></i> {{ $t('admin.btn_edit') }}
                                </a>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-danger vb-delete-btn"
                                    data-type="custom_page"
                                    data-code="{{ $cp->target_code }}"
                                    data-title="{{ $cp->title }}"
                                >
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                {{ $t('admin.custom_pages_empty') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Active Theme Pages --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold"><i class="fa fa-layer-group text-primary me-2"></i>{{ $t('admin.theme_pages_title') }} ({{ $themeName }})</h5>
            <small class="text-muted">{{ $t('admin.theme_pages_help') }}</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>{{ $t('admin.col_page') }}</th>
                        <th>{{ $t('admin.col_code') }}</th>
                        <th>{{ $t('admin.col_permalink') }}</th>
                        <th>{{ $t('admin.col_override') }}</th>
                        <th class="text-end">{{ $t('admin.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($themePages as $tp)
                        @php $saved = $savedByKey['page:'.$tp['code']] ?? null; @endphp
                        <tr>
                            <td class="fw-medium">{{ $tp['title'] }}</td>
                            <td><code>{{ $tp['code'] }}</code></td>
                            <td><code>{{ $tp['permalink'] }}</code></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="form-check form-switch m-0">
                                        <input
                                            class="form-check-input vb-toggle-switch"
                                            type="checkbox"
                                            data-type="page"
                                            data-code="{{ $tp['code'] }}"
                                            {{ $saved && $saved->status ? 'checked' : '' }}
                                        >
                                    </div>
                                    <span class="badge {{ $saved && $saved->status ? 'bg-success' : ($saved ? 'bg-warning text-dark' : 'bg-light text-dark border') }} vb-status-badge">
                                        {{ $saved && $saved->status ? $t('admin.status_active_visual') : ($saved ? $t('admin.status_draft_saved') : $t('admin.status_theme_default')) }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-end">
                                <a href="{{ $studioBaseUrl }}?type=page&code={{ urlencode($tp['code']) }}&ui_lang={{ $uiLocale }}" class="btn btn-sm btn-primary me-1">
                                    <i class="fa fa-magic me-1"></i> {{ $t('admin.btn_edit_visually') }}
                                </a>
                                @if($saved)
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary vb-delete-btn"
                                        data-type="page"
                                        data-code="{{ $tp['code'] }}"
                                        data-title="{{ $tp['title'] }}"
                                        title="{{ $t('admin.btn_reset_title') }}"
                                    >
                                        <i class="fa fa-undo"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Create Custom Page Modal --}}
<div class="modal fade" id="vbNewPageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="vbCreatePageForm">
            <div class="modal-header">
                <h5 class="modal-title">{{ $t('admin.modal_new_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">{{ $t('admin.label_page_title') }}</label>
                    <input type="text" class="form-control" name="title" placeholder="{{ $t('admin.placeholder_page_title') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ $t('admin.label_slug') }}</label>
                    <div class="input-group">
                        <span class="input-group-text">/</span>
                        <input type="text" class="form-control" name="slug" placeholder="{{ $t('admin.placeholder_slug') }}">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">{{ $t('admin.label_starter_template') }}</label>
                    <select class="form-select" name="template_id">
                        <option value="">{{ $t('admin.option_blank_page') }}</option>
                        @foreach($templates as $tpl)
                            @if(!in_array($tpl['category'], ['header', 'footer'], true))
                                <option value="{{ $tpl['id'] }}">[{{ $tpl['badge'] ?? $tpl['category'] }}] {{ $tpl['name'] }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="text-danger small d-none" id="vbCreateError"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ $t('admin.btn_cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ $t('admin.btn_create_open') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const confirmTpl = @json($t('admin.confirm_delete', ['title' => '__TITLE__']));
    const errToggleMsg = @json($t('admin.err_toggle'));
    const errCreateMsg = @json($t('admin.err_create'));

    document.querySelectorAll('.vb-toggle-switch').forEach(function (sw) {
        sw.addEventListener('change', async function () {
            const res = await fetch(@json($apiToggleUrl), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ type: sw.dataset.type, code: sw.dataset.code, status: sw.checked })
            });
            if (res.ok) {
                location.reload();
            } else {
                sw.checked = !sw.checked;
                alert(errToggleMsg);
            }
        });
    });

    document.querySelectorAll('.vb-delete-btn').forEach(function (btn) {
        btn.addEventListener('click', async function () {
            if (!confirm(confirmTpl.replace('__TITLE__', btn.dataset.title || ''))) return;
            const res = await fetch(@json($apiDeleteUrl), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ type: btn.dataset.type, code: btn.dataset.code })
            });
            if (res.ok) location.reload();
        });
    });

    const form = document.getElementById('vbCreatePageForm');
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const errBox = document.getElementById('vbCreateError');
            errBox.classList.add('d-none');
            const fd = new FormData(form);
            const res = await fetch(@json($apiCreateUrl), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({
                    title: fd.get('title'),
                    slug: fd.get('slug'),
                    template_id: fd.get('template_id')
                })
            });
            const data = await res.json();
            if (!res.ok) {
                errBox.textContent = data.error || errCreateMsg;
                errBox.classList.remove('d-none');
                return;
            }
            window.location.href = data.studioUrl;
        });
    }
});
</script>
