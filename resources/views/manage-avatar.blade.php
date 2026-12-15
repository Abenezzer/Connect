<x-layout>
   
    <div class="my-5 container container--narrow">
        <form action="/manage-avatar" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="avatar" id="">
            @error('avatar')
            <p class="text-danger">{{$message}}</p>
                
            @enderror
            <div class="my-2">  <button type="submit" class="btn btn-primary block">Save</button></div>
        </form>
    </div>
</x-layout>
