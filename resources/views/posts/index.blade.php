
<div style="max-width:800px; margin:0px auto; padding:20px; font-family:Arial, sans-serif; ">

    <a href="{{ route('posts.create') }}"
        style="display:inline-block; padding:8px 12px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px; margin-bottom:15px;">
        Create Post
    </a>

    @foreach ($posts as $post)
        <div style="border:1px solid #ddd; padding:15px; margin-bottom:15px; border-radius:6px; background:#f9f9f9;">
            <h3 style="margin:0 0 10px; color:#333;">{{ $post->title }}</h3>
            <p style="margin:0 0 15px; color:#555;">{{ $post->description }}</p>

            <a href="{{ route('posts.edit', $post->id) }}"
                style="display:inline-block; padding:6px 10px; background:#007bff; color:#fff; text-decoration:none; border-radius:4px; margin-right:10px;">
                Edit
            </a>

            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit"
                    style="padding:6px 10px; background:#dc3545; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                    Delete
                </button>
            </form>
        </div>
    @endforeach

</ul>

</div>
