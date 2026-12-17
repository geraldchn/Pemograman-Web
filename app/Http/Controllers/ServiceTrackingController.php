<?php

namespace App\Http\Controllers;

use App\Models\Bengkel;
use App\Models\Laptop;
use App\Models\ServiceBooking;
use App\Models\User;
use Illuminate\Http\Request;

class ServiceTrackingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $kataCari = $request->input('q');

        $bookings = ServiceBooking::query();

        if ($user->hasRole('admin_bengkel')) {
            $idBengkel = Bengkel::where('user_id', $user->id)->pluck('id');
            $bookings = $bookings->whereIn('bengkel_id', $idBengkel);
        } elseif ($user->hasRole('admin') == false) {
            $idLaptopSaya = Laptop::where('user_id', $user->id)->pluck('id');
            $bookings = $bookings->whereIn('laptop_id', $idLaptopSaya);
        }

        if ($user->hasRole('admin', 'admin_bengkel') && $kataCari != '') {
            $idPemilik = User::where('name', 'like', '%' . $kataCari . '%')->pluck('id');

            $idLaptopCocok = Laptop::where('brand', 'like', '%' . $kataCari . '%')
                ->orWhere('model', 'like', '%' . $kataCari . '%')
                ->orWhere('serial_number', 'like', '%' . $kataCari . '%')
                ->orWhereIn('user_id', $idPemilik)
                ->pluck('id');

            $bookings = $bookings->whereIn('laptop_id', $idLaptopCocok);
        }

        $bookings = $bookings->orderByDesc('id')->paginate(9)->withQueryString();

        return view('tracking.index', compact('bookings'));
    }
}
