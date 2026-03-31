<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function index(Request $request)
    {
        $companies = DB::table('company_profiles')
            ->when($request->input('name'), function ($query, $name) {
                return $query->where('name', 'like', '%' . $name . '%');
            })
            ->paginate(5);
        return view('pages.company_profile.index', compact('companies'));
    }

    public function create()
    {
        $banners = DB::table('company_profiles')->get();
        return view('pages.company_profile.create');
    } 

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:15',
            'website' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'latitude' => 'required|string|max:20',
            'longitude' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:6480',
        ]);

        CompanyProfile::create($request->all());
        return redirect()->route('company-profiles.index')->with('success', 'Company profile created successfully.');
    }

     public function show($id)
    {
        return view('pages.company_profile.show', [
            'profile' => CompanyProfile::findOrFail($id),
        ]);
    }

    public function edit($id)
    {
        $companyProfile = CompanyProfile::findOrFail($id);
        return view('pages.company_profile.edit', compact('companyProfile'));
    }
    
    

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:15',
            'website' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'latitude' => 'required|string|max:20',
            'longitude' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:6480',
        ]);

        $data = $request->all();
        $companyProfile = CompanyProfile::findOrFail($id);


        if ($request->hasFile('logo')) {

            if ($companyProfile->logo) {
                Storage::disk('public')->delete($companyProfile->logo);
            }

            $file = $request->file('logo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('images/logos', $filename, 'public');
            $data['logo'] = $filePath;
        }

        $companyProfile->update($data);

        return redirect()->route('company-profiles.index')->with('success', 'Company profile updated successfully!');
    }

    public function destroy($id)
    {
        $company = CompanyProfile::findOrFail($id);
        $company->delete();
        return redirect()->route('company-profiles.index')->with('success', 'Company profile deleted successfully.');
    }
}
