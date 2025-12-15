<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function respond($data, $status = 200)
    {
        if (request()->header('Accept') === 'application/xml') {
            return response($this->toXml($data), $status)
                ->header('Content-Type', 'application/xml');
        }

        return response()->json($data, $status);
    }

    private function toXml($data)
    {
        $xml = new \SimpleXMLElement('<response/>');

        foreach (collect($data)->toArray() as $key => $value) {
            if (is_array($value)) {
                $item = $xml->addChild('item');
                foreach ($value as $k => $v) {
                    $item->addChild($k, htmlspecialchars($v));
                }
            } else {
                $xml->addChild($key, htmlspecialchars($value));
            }
        }

        return $xml->asXML();
    }

    // GET /api/bookings
    public function index()
    {
        return $this->respond(Booking::all());
    }

    // POST /api/bookings
    public function store(Request $request)
    {
        $booking = Booking::create($request->validate([
            'customer_name' => 'required|string',
            'booking_date' => 'required|date',
            'address' => 'required|string',
            'location' => 'required|string',
            'status' => 'nullable|string',
        ]));

        return $this->respond($booking, 201);
    }

    // GET /api/bookings/{id}
    public function show($id)
    {
        return $this->respond(Booking::findOrFail($id));
    }

    // PUT /api/bookings/{id}
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update($request->validate([
            'customer_name' => 'sometimes|string',
            'booking_date' => 'sometimes|date',
            'address' => 'sometimes|string',
            'location' => 'sometimes|string',
            'status' => 'sometimes|string',
        ]));

        return $this->respond($booking);
    }

    // DELETE /api/bookings/{id}
    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();

        return $this->respond(['message' => 'Booking deleted']);
    }
}
