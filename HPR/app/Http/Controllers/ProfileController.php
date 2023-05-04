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
}