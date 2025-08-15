@props(['meta'])
@php($page = $meta['page'] ?? 1)
@php($per = $meta['per_page'] ?? 20)
@php($total = $meta['total'] ?? 0)
@php($last = (int) ceil(max(1, $total) / max(1, $per)))
<div class="flex items-center justify-between mt-4 text-sm">
    <div>Showing page {{ $page }} of {{ $last }} ({{ $total }} records)</div>
    <div class="space-x-2">
        @if($page>1)
        <a class="px-3 py-1 border rounded" href="?page={{ $page-1 }}&per_page={{ $per }}">Prev</a>
        @endif
        @if($page<$last) <a class="px-3 py-1 border rounded" href="?page={{ $page+1 }}&per_page={{ $per }}">Next</a>
            @endif
    </div>
</div>