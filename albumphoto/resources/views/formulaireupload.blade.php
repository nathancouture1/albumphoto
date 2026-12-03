@extends('app')
@section('content')
    <a href="{{ route('album', ['id' => $id]) }}"><i class="fa-solid fa-arrow-left"></i></a>
    <div class="forms">
        <form method="POST" action="{{ route("uploadphoto", ["id" => $id])}}" enctype="multipart/form-data" id="uploadphoto">
            <div class="champ">
                <i class="fas fa-heading"></i>
                <input type="text" placeholder="Titre de la photo" name="titrephoto" value="{{ old('titrephoto') }}">
            </div>
            
            <div class="champ">
                <i class="fas fa-image"></i>
                <label for="photo" id="boutonupload">
                Choisir une photo
                    <input type="file" name="ajoutphoto" id="photo" accept="image/*">
                </label>
            </div>
            
            <div class="champ">
                <i class="fas fa-pen-to-square"></i>
                <input type="number" min='1' max='5' placeholder="Note de la photo (1 à 5)" name="note" value="{{ old('note') }}"> 
            </div>

             <div class="champ">
                <i class="fas fa-hashtag"></i>
                <input type="text" placeholder="Tags séparés par une virgule" name="tags" id="tags"> 
            </div>

             <div class="champ">
                <input type="submit" value="Ajouter la photo">
            </div>
        </form>
    </div>
   
  
@endsection