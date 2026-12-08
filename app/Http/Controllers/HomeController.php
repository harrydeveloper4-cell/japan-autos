<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use App\Models\Inquiry;
use App\Models\Config;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredCars = Car::with(['primaryImage', 'seller'])
            ->available()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        $makes = Car::available()
            ->distinct()
            ->pluck('make')
            ->sort()
            ->values();

        return view('homepage', compact('featuredCars', 'makes'));
    }

    public function search(Request $request)
    {
        return redirect()->route('cars.index', $request->only(['make', 'model', 'min_price', 'max_price']));
    }

    public function getUsers()
    {
        $users = User::with('ordersAsBuyer')->latest()->get();
        return view('admin.users.index')->with(compact('users'));
    }

    public function userDetail($id)
    {
        $user = User::with(['ordersAsBuyer.car'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Status switch karein
        $user->status = ($user->status === 'active') ? 'inactive' : 'active';
        $user->save();

        return response()->json([
            'success' => true,
            'message' => "User status updated to {$user->status} successfully.",
            'status' => $user->status
        ]);
    }

    public function getSettings()
    {
        $settings = Config::all();
        return view('admin.settings.index', compact('settings'));
    }

    public function storeSetting(Request $request)
    {
        $request->validate([
            // 'key' => 'required|string|max:255|unique:configs,key',
            'type' => 'required|string|in:text,url,image,phone',
            'value' => $request->type === 'image' ? 'required|image|mimes:jpeg,png,jpg,gif|max:2048' : 'required|string',
        ]);

        $value = $request->value;

        if ($request->type === 'image' && $request->hasFile('value')) {
            $file = $request->file('value');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/settings'), $filename);
            $value = 'uploads/settings/' . $filename;
        }

        Config::create([
            'key' => $request->key,
            'type' => $request->type,
            'value' => $value,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Setting created successfully.']);
        }

        return redirect()->back()->with('success', 'Setting created successfully.');
    }

    public function editSetting($id)
    {
        $config = Config::findOrFail($id);
        return response()->json($config);
    }

    public function updateSetting(Request $request, Config $config)
    {
        $request->validate([
            'key' => 'required|string|max:255|unique:configs,key,' . $config->id,
            'type' => 'required|string|in:text,url,image,phone',
            'value' => $request->type === 'image' ? 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048' : 'required|string',
        ]);

        $value = $config->value;

        if ($request->type === 'image' && $request->hasFile('value')) {
            $file = $request->file('value');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/settings'), $filename);
            $value = 'uploads/settings/' . $filename;
        } elseif ($request->type !== 'image') {
            $value = $request->value;
        }

        $config->update([
            'key' => $request->key,
            'type' => $request->type,
            'value' => $value,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Setting updated successfully.']);
        }

        return redirect()->back()->with('success', 'Setting updated successfully.');
    }

    public function deleteSetting(Request $request, Config $config)
    {
        $config->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => 'Setting deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Setting deleted successfully.');
    }

    public function submitInquiry(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Inquiry::create($request->all());

        return redirect()->back()->with('success', 'Your inquiry has been submitted.');
    }
}
