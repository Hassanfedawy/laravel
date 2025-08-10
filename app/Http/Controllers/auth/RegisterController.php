<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Helpers\ApiResponse;
use Illuminate\Validation\ValidationException;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register'); // Optional for web
    }

    public function register(Request $request)
    {
        try {
            // ✅ Validate request using Laravel rules
            $validated = $request->validate([
                'name'         => 'required|string|max:255',
                'email'        => 'required|string|email|max:255|unique:users',
                'password'     => 'required|string|confirmed|min:8',
                'gender'       => 'required|in:male,female',
                'mobile'       => [
                    'required',
                    'regex:/^(?:\+?20|0020|\(20\)|0)?1[0-2,5][0-9]{8}$/'
                ],
                'photo'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'national_id'  => [
                    'required',
                    'string',
                    'size:14',
                    'unique:users',
                    'regex:/^[23][0-9]{13}$/'
                ],
                'birth_date'   => 'required|date|before:today',
            ]);
        } catch (ValidationException $e) {
            return ApiResponse::error('Validation failed', 422, $e->errors());
        }

        $nid = $validated['national_id']; //CYYMMDDXXXXGX
        $century = substr($nid, 0, 1);
        $year    = substr($nid, 1, 2);
        $month   = substr($nid, 3, 2);
        $day     = substr($nid, 5, 2);

        // ✅ Validate century code
        if ($century == '2') {
            $fullYear = '19' . $year;
        } elseif ($century == '3') {
            $fullYear = '20' . $year;
        } else {
            return ApiResponse::error('Invalid national ID century code.', 422);
        }

        // ✅ Validate birth date match
        $derivedBirthdate = "$fullYear-$month-$day";
        if ($derivedBirthdate !== $validated['birth_date']) {
            return ApiResponse::error('Birth date does not match national ID.', 422);
        }

        // ✅ Validate gender match
        $genderDigit = (int)substr($nid, 12, 1);
        $derivedGender = $genderDigit % 2 === 0 ? 'female' : 'male';

        if ($derivedGender !== $validated['gender']) {
            return ApiResponse::error('Gender does not match national ID.', 422);
        }

        // ✅ Handle photo upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('profile_photos', 'public');
        }

        // ✅ Create user
        $user = User::create([
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'mobile'       => $validated['mobile'],
            'national_id'  => $validated['national_id'],
            'birth_date'   => $validated['birth_date'],
            'gender'       => $validated['gender'],
            'photo'        => $photoPath,
        ]);

        return ApiResponse::success($user, 'Account created successfully', 201);
    }
}
