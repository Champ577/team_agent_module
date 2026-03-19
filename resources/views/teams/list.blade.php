<select name="team_id" class="form-control">

@foreach($teams as $id=>$name)

<option value="{{$id}}">{{$name}}</option>

@endforeach

</select>