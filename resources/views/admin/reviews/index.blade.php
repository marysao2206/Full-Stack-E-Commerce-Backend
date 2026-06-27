@extends('layouts.admin')

@section('title', 'Reviews - ShopAdmin')
@section('page-title', 'Reviews')
@section('breadcrumb', 'Reviews Management')

@section('content')
<div class="bg-white/5 rounded-xl border border-white/5 overflow-hidden">
    <div class="p-5 border-b border-white/5">
        <h3 class="font-semibold">All Reviews</h3>
    </div>
    <div class="divide-y divide-white/5">
        @forelse($reviews as $review)
        <div class="p-5 hover:bg-white/5 transition">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-4 flex-wrap">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center font-medium text-white">
                                {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-medium">{{ $review->user->name ?? 'Unknown' }}</p>
                                <p class="text-sm text-gray-500">on {{ $review->product->name ?? 'Product' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-600' }} text-sm"></i>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-500">{{ $review->created_at->format('M d, Y') }}</span>
                    </div>
                    <p class="mt-2 text-gray-300">{{ $review->comment }}</p>
                </div>
                <div class="flex items-center gap-3 ml-4">
                    @if(!$review->is_approved)
                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="p-1.5 rounded-lg hover:bg-white/5 text-gray-400 hover:text-green-400 transition">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                    @endif
                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Delete this review?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-1.5 rounded-lg hover:bg-red-500/10 text-gray-400 hover:text-red-400 transition">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-gray-500">No reviews found</div>
        @endforelse
    </div>
    @if(isset($reviews) && method_exists($reviews, 'links'))
    <div class="p-5 border-t border-white/5">
        {{ $reviews->links() }}
    </div>
    @endif
</div>
@endsection