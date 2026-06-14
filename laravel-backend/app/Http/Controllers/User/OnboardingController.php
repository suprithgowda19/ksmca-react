<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OnboardingController extends Controller
{
    /**
     * Store user onboarding profile details dynamically based on category
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->profile_completed) {
            return response()->json([
                'status' => 'error',
                'message' => 'Onboarding has already been completed.'
            ], 422);
        }

        // 1. Dynamic Validation Rules based on Category
        $rules = [
            'candidate_category' => 'required|in:general,sc_st',
            'caste_certificate'  => 'required_if:candidate_category,sc_st|file|max:5120',
            'terms_accepted'     => 'accepted',
        ];

        $category = $user->category;

        if ($category === 'msme' || $category === 'startup') {
            $rules = array_merge($rules, [
                'enterprise_name'      => 'required|string|max:255',
                'aadhaar_number'       => 'required|digits:12',
                'pan_number'           => 'required|string|size:10',
                'gst_number'           => 'nullable|string|max:255',
                'organization_type'    => 'required|string|max:255',
                'date_of_commencement' => 'required|date',
                'city'                 => 'required|string|max:255',
                'district'             => 'required|string|max:255',
                'state'                => 'required|string|max:255',
                'pin_code'             => 'required|digits:6',
                'is_woman_entrepreneur'=> 'required|boolean',
                'description'          => 'required|string',
            ]);
        } elseif ($category === 'institution') {
            $rules = array_merge($rules, [
                'institution_name' => 'required|string|max:255',
                'institution_type' => 'required|in:college,university,training_center',
                'website'          => 'nullable|url',
                'city'             => 'required|string|max:255',
                'state'            => 'required|string|max:255',
            ]);
        } elseif ($category === 'intern') {
            $rules = array_merge($rules, [
                'college_name'  => 'required|string|max:255',
                'qualification' => 'required|string|max:255',
                'gender'        => 'required|in:male,female,other',
            ]);
        } elseif ($category === 'partner') {
            $rules = array_merge($rules, [
                'partner_name'     => 'required|string|max:255',
                'partner_tier'     => 'required|in:associate,active,strategic,special_collaboration',
                'partner_category' => 'required|string|max:255',
                'city'             => 'required|string|max:255',
                'state'            => 'required|string|max:255',
            ]);
        }

        $validated = $request->validate($rules);

        // 2. Handle Certificate Upload (if SC/ST)
        $casteCertificatePath = null;
        if ($request->hasFile('caste_certificate')) {
            $file = $request->file('caste_certificate');
            $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
            $casteCertificatePath = $file->storeAs('caste-certificates', $filename, 'public');
        }

        // 3. Process database transactional updates
        DB::transaction(function () use ($user, $validated, $casteCertificatePath, $category) {
            
            // Extract core fields to update the User model
            $user->update([
                'candidate_category' => $validated['candidate_category'],
                'gender'             => $validated['gender'] ?? $user->gender,
                'profile_completed'  => true,
            ]);

            // Clean up files and tokens from database payload
            $profileData = collect($validated)->except([
                'caste_certificate',
                'terms_accepted',
            ])->toArray();

            if ($casteCertificatePath) {
                $profileData['caste_certificate_path'] = $casteCertificatePath;
            }

            // Create unified profile card
            Profile::create([
                'user_id'           => $user->id,
                'profile_title'     => $validated['enterprise_name'] ?? $validated['institution_name'] ?? $validated['partner_name'] ?? $user->name,
                'about_description' => $validated['description'] ?? null,
                'profile_data'      => $profileData
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Profile onboarding completed successfully!'
        ]);
    }
}
