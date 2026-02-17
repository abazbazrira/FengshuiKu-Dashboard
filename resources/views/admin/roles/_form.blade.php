@php
    $selected = old('permissions', $selectedPermissionIds ?? []);
    $groupLabels = [
        'dashboard' => 'Dashboard',
        'users' => 'Users',
        'roles' => 'Roles',
        'permissions' => 'Permissions',
    ];
@endphp

<div class="form-group">
    <label>Role Name</label>
    <input name="name" class="form-control" value="{{ old('name', $role->name ?? '') }}" required>
</div>

<div class="form-group">
    <div class="d-flex justify-content-between align-items-center">
        <label class="mb-0">Permissions (admin.*)</label>
        <input id="permSearch" class="form-control form-control-sm" style="max-width: 280px;"
            placeholder="Search permission...">
    </div>

    @if ($permissionGroups->isEmpty())
        <div class="alert alert-warning mt-3 mb-0">
            Permissions masih kosong. Jalankan seeder / rbac generate.
        </div>
    @else
        <div class="accordion mt-3" id="permAccordion">
            @foreach ($permissionGroups as $group => $perms)
                @php
                    $title = $groupLabels[$group] ?? ucwords(str_replace(['-', '_'], ' ', $group));
                    $collapseId = 'collapse_' . $group;
                    $headingId = 'heading_' . $group;
                @endphp

                <div class="card">
                    <div class="card-header" id="{{ $headingId }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <button class="btn btn-link p-0" type="button" data-toggle="collapse"
                                data-target="#{{ $collapseId }}" aria-expanded="true"
                                aria-controls="{{ $collapseId }}">
                                <b>{{ $title }}</b>
                                <span class="text-muted">({{ $perms->count() }})</span>
                            </button>

                            <div>
                                <button type="button" class="btn btn-xs btn-outline-primary"
                                    data-check-all="{{ $group }}">Check all</button>
                                <button type="button" class="btn btn-xs btn-outline-secondary"
                                    data-uncheck-all="{{ $group }}">Uncheck</button>
                            </div>
                        </div>
                    </div>

                    <div id="{{ $collapseId }}" class="collapse" aria-labelledby="{{ $headingId }}"
                        data-parent="#permAccordion">
                        <div class="card-body">
                            <div class="row">
                                @foreach ($perms as $p)
                                    <div class="col-md-6 perm-item" data-text="{{ strtolower($p->name) }}"
                                        data-group="{{ $group }}">
                                        <div class="custom-control custom-checkbox mb-2">
                                            <input type="checkbox" class="custom-control-input perm-checkbox"
                                                id="perm_{{ $p->id }}" name="permissions[]"
                                                value="{{ $p->id }}" data-group="{{ $group }}"
                                                @checked(in_array($p->id, $selected))>
                                            <label class="custom-control-label" for="perm_{{ $p->id }}">
                                                {{ $p->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@section('js')
    @parent
    <script>
        $(function() {
            // Search filter
            $('#permSearch').on('keyup', function() {
                const q = ($(this).val() || '').toLowerCase().trim();
                $('.perm-item').each(function() {
                    const text = $(this).data('text') || '';
                    $(this).toggle(!q || text.includes(q));
                });
            });

            // Check all in group
            $('[data-check-all]').on('click', function() {
                const group = $(this).data('check-all');
                $(`.perm-checkbox[data-group="${group}"]`).prop('checked', true);
            });

            // Uncheck all in group
            $('[data-uncheck-all]').on('click', function() {
                const group = $(this).data('uncheck-all');
                $(`.perm-checkbox[data-group="${group}"]`).prop('checked', false);
            });
        });
    </script>
@stop
