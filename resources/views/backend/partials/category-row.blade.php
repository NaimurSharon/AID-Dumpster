<!-- resources/views/admin/blog-categories/partials/category-row.blade.php -->
<tr class="category-row level-{{ $level }}">
    <td>
        <strong>{{ $category->name }}</strong>
        @if($category->language === 'esp')
            <span class="badge bg-info ms-2">ES</span>
        @endif
    </td>
    <td>{{ Str::limit($category->description, 50) }}</td>
    <td><code>{{ $category->slug }}</code></td>
    <td>
        <span class="category-badge">{{ $category->posts->count() ?? 0 }} posts</span>
    </td>
    <td class="category-actions">
        <button class="btn btn-sm btn-outline-primary edit-category"
            data-id="{{ $category->id }}"
            data-name="{{ $category->name }}"
            data-slug="{{ $category->slug }}"
            data-desc="{{ $category->description }}"
            data-parent="{{ $category->parent_id }}"
            data-lang="{{ $category->language }}">
            <i class="fas fa-edit"></i>
        </button>
        
        <form action="{{ route('admin.blog-categories.destroy', $category->id) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    </td>
</tr>

@foreach($category->children as $child)
    @include('backend.partials.category-row', ['category' => $child, 'level' => $level + 1])
@endforeach