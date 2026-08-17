<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use App\Models\DoctorFamily;
use App\Models\DoctorProfession;
use App\Models\DoctorPublication;
use App\Models\DoctorAward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorProfileController extends Controller
{
    /**
     * Display the specified doctor profile
     */
    public function show(string $memberId)
    {
        $profile = DoctorProfile::with(['families', 'professions', 'publications', 'awards'])
            ->where('Memberid', $memberId)
            ->firstOrFail();

        return view('doctor.profile', compact('profile'));
    }

    /**
     * Show the edit / update form
     */
    public function edit(string $memberId)
    {
        $profile = DoctorProfile::where('Memberid', $memberId)->first();
        return view('doctor.edit', compact('profile', 'memberId'));
    }

    /**
     * Store or Update doctor profile and related details
     */
    public function update(Request $request, string $memberId)
    {
        $data = $request->validate([
            'FullName'         => 'required|string|max:255',
            'FatherName'       => 'nullable|string|max:255',
            'DateofBirth'      => 'nullable|string|max:50',
            'Gender'           => 'nullable|string|max:20',
            'Email'            => 'required|email|max:255',
            'Mobile'           => 'required|string|max:20',
            'AlternateMobile'  => 'nullable|string|max:20',
            'MbbsUniversity'   => 'nullable|string|max:255',
            'MbbsCollege'      => 'nullable|string|max:255',
            'MbbsYear'         => 'nullable|string|max:10',
            'PgUniversity'     => 'nullable|string|max:255',
            'PgCollege'        => 'nullable|string|max:255',
            'PgYear'           => 'nullable|string|max:10',
            'NativeDistrict'   => 'nullable|string|max:255',
            'Pincode'          => 'nullable|string|max:20',
            'PresentAddress'   => 'nullable|string',
            'PermanentAddress' => 'nullable|string',
            'hobbies'          => 'nullable|string',
            'profile'          => 'nullable|string',
            'Photo'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('Photo')) {
            $path = $request->file('Photo')->store('doctor_photos', 'public');
            $data['Photo'] = $path;
        }

        $profile = DoctorProfile::updateOrCreate(
            ['Memberid' => $memberId],
            $data
        );

        // Process dynamic family members
        if ($request->filled('family_relations')) {
            foreach ($request->input('family_relations') as $familyData) {
                if (!empty($familyData['name'])) {
                    DoctorFamily::updateOrCreate(
                        ['id' => $familyData['id'] ?? null],
                        [
                            'RegistrationID' => $profile->id,
                            'Memberid'       => $memberId,
                            'Relation'       => $familyData['relation'] ?? null,
                            'Name'           => $familyData['name'],
                            'Qualification'  => $familyData['qualification'] ?? null,
                            'Designation'    => $familyData['designation'] ?? null,
                        ]
                    );
                }
            }
        }

        return redirect()->route('doctor.profile.show', $memberId)
            ->with('success', 'Profile updated successfully.');
    }
}
