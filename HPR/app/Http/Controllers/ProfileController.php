<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\User;

class ProfileController extends Controller
{
    public function getProfile()
    {
        echo "ProfileController index";

        $user = User::where('id', auth()->user()->id)->first();

        echo $user;

        if ($user->address_id == null) {

            $address = new Address();
            $address->country = null;
            $address->town = null;
            $address->street = null;
            $address->number = null;
            $address->postcode = null;

            return view('profile', ['user' => $user, 'address' => $address]);
        }

        $address = Address::where('id', $user->address_id)->first();

        echo $address;

        return view('profile', ['user' => $user, 'address' => $address]);
    }

    public function save(Request $request){
        $name = $request['name'];
        $surname = $request['lastname'];
        $email = $request['email'];
        $phone_number = $request['phone_number'];
        $country = $request['country'];
        $town = $request['town'];
        $street = $request['street'];
        $number = $request['number'];
        $postcode = $request['postcode'];

        $user = User::where('id', auth()->user()->id)->first();

        if ($user->address_id == null) {
            $address = new Address();
        } else {
            $address = Address::where('id', $user->address_id)->first();
        }

        $address->country = $country;
        $address->town = $town;
        $address->street = $street;
        $address->number = $number;
        $address->postcode = $postcode;
        $address->save();


        $user->name = $name;
        $user->lastname = $surname;
        $user->email = $email;
        $user->phone_number = $phone_number;
        $user->address_id = $address->id;
        $user->save();


        return response()->json(['success' => $user]);
    }
}