<?php

namespace App\Http\Controllers;

use App\Models\ServiceBooking;
use App\Models\ServiceUpdate;
use Illuminate\Http\Request;

class ServiceUpdateController extends Controller
{
    public function store(Request $request, ServiceBooking $booking)
    {
        $request->validate([
            'status' => 'required',
        ]);

        ServiceUpdate::create([
            'service_booking_id' => $booking->id,
            'user_id' => $request->user()->id,
            'status' => $request->input('status'),
            'note' => $request->input('note'),
        ]);

        return back()->with('success', 'Progress update added.');
    }

    public function update(Request $request, ServiceUpdate $update)
    {
        $update->update(['note' => $request->input('note')]);

        return back()->with('success', 'Note updated.');
    }

    public function destroy(ServiceUpdate $update)
    {
        $update->delete();

        return back()->with('success', 'Latest update deleted.');
    }
}
