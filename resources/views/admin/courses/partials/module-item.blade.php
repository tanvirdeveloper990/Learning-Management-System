<div class="module-row" data-id="{{ $module->id }}">
    <div class="d-flex align-items-center gap-2 flex-grow-1">
        <i class="fa fa-grip-vertical drag-handle module-drag-handle"></i>

        <div class="module-type-icon type-{{ $module->type }}">
            @if ($module->type === 'video')
                <i class="fa fa-video"></i>
            @elseif ($module->type === 'audio')
                <i class="fa fa-music"></i>
            @else
                <i class="fa fa-file"></i>
            @endif
        </div>

        <div>
            <div class="fw-semibold small">{{ $module->name }}</div>
            <div class="d-flex align-items-center gap-2 mt-1">
                <span class="access-badge access-{{ $module->access_status }}">
                    {{ ucfirst($module->access_status) }}
                </span>
                @if ($module->duration)
                    <span class="text-muted small"><i class="fa fa-clock"></i> {{ $module->duration }}</span>
                @endif
                @if ($module->type === 'video' && $module->video_link)
                    <a href="{{ $module->video_link }}" target="_blank" class="text-muted small">
                        <i class="fa fa-link"></i> Video Link
                    </a>
                @endif
            </div>

            @if ($module->files->count())
                <div class="mt-1">
                    @foreach ($module->files as $file)
                        <span class="file-chip" data-file-id="{{ $file->id }}">
                            <i class="fa fa-paperclip"></i> {{ Str::limit($file->original_name, 20) }}
                            <span class="remove-file" onclick="deleteModuleFile({{ $file->id }}, this.closest('.file-chip'))">&times;</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex gap-1">
        <button type="button" class="icon-btn icon-btn-edit" title="Edit"
            onclick='openEditModuleModal(@json($module))'>
            <i class="fa fa-edit"></i>
        </button>
        <button type="button" class="icon-btn icon-btn-delete" title="Delete" onclick="deleteModule({{ $module->id }})">
            <i class="fa fa-trash"></i>
        </button>
    </div>
</div>