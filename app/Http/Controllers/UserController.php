<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Actions\Fortify\CreateNewUser;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\User;
use Exeption;


class UserController extends Controller
{
    public function store(Request $request)
    {
        try{
            
            $user = User::create($request->all());

            return response()->json([
                "message"=>"Created Successfully",
                "data"=>$user], 201);
        }catch(Exeption $e){
            return response()->json($e->getMessage(), 500);
        }

    }

    public function show(int $id){
        $user = User::find($id);

        if(!$user) return response()->json("not successful", 500);

        return response()->json($user);
    }

    public function update(Request $request, int $id)
    {
        $user = User::find($id);

        if (!$user){
            return response()->json("User not found", 404);
        }
        $action = new UpdateUserProfileInformation();
        $action->update($user, $request->all());

        return response()->json($user->fresh());

    }
    public function destroy(int $id)
    {
        $user = User::find($id);

        if (!$user) return response()->json("User not found", 404);

        $user->delete();

        return response()->json("User deleted successfully");
    }

}
