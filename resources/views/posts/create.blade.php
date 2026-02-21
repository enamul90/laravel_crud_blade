<form method="POST" action="{{ route('posts.store') }}" 
      style="border:1px solid #ddd; padding:20px; border-radius:8px; background:#f9f9f9; max-width:400px; margin: 30px auto;">
    @csrf

    <label for="title" style="display:block; font-weight:bold; margin-bottom:6px; color:#333;">Title</label>
    <input type="text" name="title" placeholder="Title" 
           style="width:100%; padding:8px; margin-bottom:12px; border:1px solid #ccc; border-radius:4px;">

    <label for="description" style="display:block; font-weight:bold; margin-bottom:6px; color:#333;">Description</label>
    <textarea name="description" 
              style="width:100%; padding:8px; height:100px; border:1px solid #ccc; border-radius:4px; margin-bottom:12px;"></textarea>

    <button type="submit" 
            style="padding:10px 15px; background:#28a745; color:#fff; border:none; border-radius:4px; cursor:pointer;">
        Save
    </button>
</form>

