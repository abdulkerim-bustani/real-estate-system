<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\PropertyImage;
use App\Models\PropertyMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class PropertyController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check()) {
            return redirect()->route('user.login');
        }

        if (Auth::user()->role !== 'admin') {
            abort(403, 'You are not allowed to access this page.');
        }

        return null;
    }

    public function index(Request $request)
    {
        $query = Property::with('images')->latest();

        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('listing_type')) {
            $query->where('listing_type', $request->listing_type);
        }

        $properties = $query->get();

        return view('properties.index', compact('properties'));
    }

    public function show($id)
    {
        $property = Property::with('images')->findOrFail($id);

        return view('properties.show', compact('property'));
    }

    public function create()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        return view('properties.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'property_type' => 'required|string',
            'listing_type' => 'required|string',
            'city' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'area' => 'nullable|integer',
            'rooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'status' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $images = $request->file('images', []);

        unset($data['images']);

        $property = Property::create($data);

        foreach ($images as $image) {
            $path = $image->store('properties', 'public');

            PropertyImage::create([
                'property_id' => $property->id,
                'image' => $path,
            ]);
        }

        return redirect()->route('properties.index')
            ->with('success', 'Property added successfully.');
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $property = Property::with('images')->findOrFail($id);

        return view('properties.edit', compact('property'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $property = Property::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'property_type' => 'required|string',
            'listing_type' => 'required|string',
            'city' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'area' => 'nullable|integer',
            'rooms' => 'nullable|integer',
            'bathrooms' => 'nullable|integer',
            'status' => 'required|string',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $images = $request->file('images', []);

        unset($data['images']);

        $property->update($data);

        foreach ($images as $image) {
            $path = $image->store('properties', 'public');

            PropertyImage::create([
                'property_id' => $property->id,
                'image' => $path,
            ]);
        }

        return redirect()->route('properties.show', $property->id)
            ->with('success', 'Property updated successfully.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $property = Property::with('images')->findOrFail($id);

        foreach ($property->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        if ($property->image) {
            Storage::disk('public')->delete($property->image);
        }

        $property->delete();

        return redirect()->route('properties.index')
            ->with('success', 'Property deleted successfully.');
    }

    public function storeMessage(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect()->route('user.login')
                ->withErrors([
                    'email' => 'Please login first to contact the owner.',
                ]);
        }

        $property = Property::findOrFail($id);

        if ($property->status !== 'available') {
            return redirect()->route('properties.show', $property->id)
                ->with('error', 'This property is not available for contact.');
        }

        $data = $request->validate([
            'phone' => 'nullable|string|max:30',
            'message' => 'required|string',
        ]);

        PropertyMessage::create([
            'property_id' => $property->id,
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'],
        ]);

        return redirect()->route('properties.show', $property->id)
            ->with('success', 'Your message has been sent successfully.');
    }

    public function messages()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $messages = PropertyMessage::with('property')->latest()->get();

        return view('properties.messages', compact('messages'));
    }

    public function dashboard()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $totalProperties = Property::count();
        $saleProperties = Property::where('listing_type', 'sale')->count();
        $rentProperties = Property::where('listing_type', 'rent')->count();
        $availableProperties = Property::where('status', 'available')->count();
        $soldProperties = Property::where('status', 'sold')->count();
        $rentedProperties = Property::where('status', 'rented')->count();
        $totalMessages = PropertyMessage::count();

        $latestProperties = Property::with('images')->latest()->take(5)->get();
        $latestMessages = PropertyMessage::with('property')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProperties',
            'saleProperties',
            'rentProperties',
            'availableProperties',
            'soldProperties',
            'rentedProperties',
            'totalMessages',
            'latestProperties',
            'latestMessages'
        ));
    }

    public function deleteMessage($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $message = PropertyMessage::findOrFail($id);

        $message->delete();

        return redirect()->route('messages.index')
            ->with('success', 'Message deleted successfully.');
    }

    public function deleteImage($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $image = PropertyImage::findOrFail($id);

        $propertyId = $image->property_id;

        Storage::disk('public')->delete($image->image);

        $image->delete();

        return redirect()->route('properties.edit', $propertyId)
            ->with('success', 'Image deleted successfully.');
    }

    public function adminProperties()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $properties = Property::with('images')->latest()->get();

        return view('admin.properties', compact('properties'));
    }
}