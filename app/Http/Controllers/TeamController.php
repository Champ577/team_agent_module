<?php
namespace App\Http\Controllers;
use App\Models\Team;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTeamRequest;

 class TeamController extends Controller{
    public function index(){
        $teams = Team::latest()->paginate(10);
        return view('teams.index',compact('teams'));
    }

    public function create(){
        return view('teams.create');
    }

    public function store(StoreTeamRequest $request){ 
        Team::create($request->validated());
        return redirect()->route('teams.index')->with('success','Team created');
    }

    public function show(Team $team){
        return view('teams.show',compact('team'));
    }

    public function edit(Team $team){
        return view('teams.edit',compact('team'));
    }

    public function update(StoreTeamRequest $request, Team $team){
        $team->update($request->validated());
        return redirect()->route('teams.index')->with('success','Team updated successfully');        
    }

    public function destroy(Team $team){
        $team->delete();
        return redirect()->route('teams.index');
    }
}
