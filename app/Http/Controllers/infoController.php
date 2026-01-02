<?php

namespace App\Http\Controllers;

use App\Models\RequestInfo;
use Illuminate\Http\Request;

class infoController extends Controller
{
    public function info(Request $request){
//  dd($request['post_name']);
$validatedData = $request->validate([
     'post_name' => 'required',
     'full_name' => 'required',

    'phone'=>'required',
    'message' => 'required',
    'email' => 'required|email'
], [
    'post_name.required' => 'Full Name field is required.',
    'full_name.required' => 'Full Name field is required.',
    'phone.required' => 'Phone field is required.',
    'email.required' => 'Email field is required.',
    'email.email' => 'Email field must be email address.',
     'message.required' => 'message field is required.',
]);
// $validator = Validator::make($request->all(), [
//     'title' => 'required',
// ]);
// dd($validatedData);
// if ($validator->fails())
// {
//     return redirect()->route('todos.index')->withErrors($validator);
// }

// Todo::create([
//     'title'=>$request->get('title')
// ]);
$infoData = RequestInfo::create($validatedData);
return back()->with('success', 'Message sent successfully.');
    }
}
