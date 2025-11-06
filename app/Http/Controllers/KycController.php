<?php

namespace App\Http\Controllers;

use App\Models\KycVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class KycController extends Controller
{
    /**
     * Show KYC verification form
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/auth');
        }

        $user = Auth::user();
        $kycVerification = KycVerification::where('user_id', $user->id)->first();

        return view('public.kyc', compact('kycVerification'));
    }

    /**
     * Store KYC verification data
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/auth');
        }

        $validator = Validator::make($request->all(), [
            'verification_type' => 'required|in:kyc,kyb',
            
            // Personal Information (KYC)
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date|before:today',
            'nationality' => 'required|string|max:255',
            'residential_address' => 'required|string|max:1000',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:20',
            'occupation' => 'required|string|max:255',
            'source_of_funds' => 'required|string|max:1000',
            
            // Business Information (KYB)
            'legal_business_name' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'country_of_incorporation' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'registration_number' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'date_of_incorporation' => 'required_if:verification_type,kyb|nullable|date|before:today',
            'business_entity_type' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'registered_business_address' => 'required_if:verification_type,kyb|nullable|string|max:1000',
            'business_email' => 'required_if:verification_type,kyb|nullable|email|max:255',
            'business_phone' => 'required_if:verification_type,kyb|nullable|string|max:20',
            'nature_of_business' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'expected_monthly_volume' => 'required_if:verification_type,kyb|nullable|string|max:255',
            
            // Authorized Signatory (KYB)
            'signatory_full_name' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'signatory_role' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'signatory_id_type' => 'required_if:verification_type,kyb|nullable|string|max:255',
            'signatory_id_number' => 'required_if:verification_type,kyb|nullable|string|max:255',
            
            // Personal Documents (KYC)
            'government_id' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'selfie' => 'required|file|mimes:jpg,jpeg,png|max:2048',
            'proof_of_address' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            
            // Business Documents (KYB)
            'certificate_of_incorporation' => 'required_if:verification_type,kyb|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'business_bank_statement' => 'required_if:verification_type,kyb|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'business_address_proof' => 'required_if:verification_type,kyb|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'tax_identification' => 'required_if:verification_type,kyb|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'ownership_list' => 'required_if:verification_type,kyb|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'signatory_id' => 'required_if:verification_type,kyb|nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'signatory_selfie' => 'required_if:verification_type,kyb|nullable|file|mimes:jpg,jpeg,png|max:2048',
        ], [
            'verification_type.required' => 'Please select a verification type.',
            'verification_type.in' => 'Please select either KYC or KYB verification.',
            
            // Personal Information
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.before' => 'Date of birth must be before today.',
            'nationality.required' => 'Nationality is required.',
            'residential_address.required' => 'Residential address is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone_number.required' => 'Phone number is required.',
            'occupation.required' => 'Occupation is required.',
            'source_of_funds.required' => 'Source of funds is required.',
            
            // Business Information
            'legal_business_name.required_if' => 'Legal business name is required for KYB verification.',
            'country_of_incorporation.required_if' => 'Country of incorporation is required for KYB verification.',
            'registration_number.required_if' => 'Registration number is required for KYB verification.',
            'date_of_incorporation.required_if' => 'Date of incorporation is required for KYB verification.',
            'date_of_incorporation.before' => 'Date of incorporation must be before today.',
            'business_entity_type.required_if' => 'Business entity type is required for KYB verification.',
            'registered_business_address.required_if' => 'Registered business address is required for KYB verification.',
            'business_email.required_if' => 'Business email is required for KYB verification.',
            'business_email.email' => 'Please enter a valid business email address.',
            'business_phone.required_if' => 'Business phone is required for KYB verification.',
            'nature_of_business.required_if' => 'Nature of business is required for KYB verification.',
            'expected_monthly_volume.required_if' => 'Expected monthly transaction volume is required for KYB verification.',
            
            // Authorized Signatory
            'signatory_full_name.required_if' => 'Signatory full name is required for KYB verification.',
            'signatory_role.required_if' => 'Signatory role is required for KYB verification.',
            'signatory_id_type.required_if' => 'Signatory ID type is required for KYB verification.',
            'signatory_id_number.required_if' => 'Signatory ID number is required for KYB verification.',
            
            // Documents
            'government_id.required' => 'Government ID document is required.',
            'government_id.file' => 'Government ID must be a file.',
            'government_id.mimes' => 'Government ID must be a JPG, PNG, or PDF file.',
            'government_id.max' => 'Government ID file size must not exceed 5MB.',
            
            'selfie.required' => 'Selfie is required.',
            'selfie.file' => 'Selfie must be a file.',
            'selfie.mimes' => 'Selfie must be a JPG or PNG file.',
            'selfie.max' => 'Selfie file size must not exceed 2MB.',
            
            'proof_of_address.required' => 'Proof of address is required.',
            'proof_of_address.file' => 'Proof of address must be a file.',
            'proof_of_address.mimes' => 'Proof of address must be a JPG, PNG, or PDF file.',
            'proof_of_address.max' => 'Proof of address file size must not exceed 5MB.',
            
            // Business Documents
            'certificate_of_incorporation.required_if' => 'Certificate of incorporation is required for KYB verification.',
            'certificate_of_incorporation.file' => 'Certificate of incorporation must be a file.',
            'certificate_of_incorporation.mimes' => 'Certificate of incorporation must be a JPG, PNG, or PDF file.',
            'certificate_of_incorporation.max' => 'Certificate of incorporation file size must not exceed 5MB.',
            
            'business_bank_statement.required_if' => 'Business bank statement is required for KYB verification.',
            'business_bank_statement.file' => 'Business bank statement must be a file.',
            'business_bank_statement.mimes' => 'Business bank statement must be a JPG, PNG, or PDF file.',
            'business_bank_statement.max' => 'Business bank statement file size must not exceed 5MB.',
            
            'business_address_proof.required_if' => 'Business address proof is required for KYB verification.',
            'business_address_proof.file' => 'Business address proof must be a file.',
            'business_address_proof.mimes' => 'Business address proof must be a JPG, PNG, or PDF file.',
            'business_address_proof.max' => 'Business address proof file size must not exceed 5MB.',
            
            'tax_identification.required_if' => 'Tax identification document is required for KYB verification.',
            'tax_identification.file' => 'Tax identification must be a file.',
            'tax_identification.mimes' => 'Tax identification must be a JPG, PNG, or PDF file.',
            'tax_identification.max' => 'Tax identification file size must not exceed 5MB.',
            
            'ownership_list.required_if' => 'Ownership list is required for KYB verification.',
            'ownership_list.file' => 'Ownership list must be a file.',
            'ownership_list.mimes' => 'Ownership list must be a JPG, PNG, or PDF file.',
            'ownership_list.max' => 'Ownership list file size must not exceed 5MB.',
            
            'signatory_id.required_if' => 'Signatory ID document is required for KYB verification.',
            'signatory_id.file' => 'Signatory ID must be a file.',
            'signatory_id.mimes' => 'Signatory ID must be a JPG, PNG, or PDF file.',
            'signatory_id.max' => 'Signatory ID file size must not exceed 5MB.',
            
            'signatory_selfie.required_if' => 'Signatory selfie is required for KYB verification.',
            'signatory_selfie.file' => 'Signatory selfie must be a file.',
            'signatory_selfie.mimes' => 'Signatory selfie must be a JPG or PNG file.',
            'signatory_selfie.max' => 'Signatory selfie file size must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        
        // Check if user already has a KYC verification
        $existingKyc = KycVerification::where('user_id', $user->id)->first();
        if ($existingKyc && $existingKyc->status !== 'rejected') {
            return redirect()->back()
                ->with('error', 'You already have a KYC verification in progress or approved.');
        }

        // Handle file uploads
        $data = $request->except(['government_id', 'selfie', 'proof_of_address', 'certificate_of_incorporation', 'business_bank_statement', 'business_address_proof', 'tax_identification', 'ownership_list', 'signatory_id', 'signatory_selfie']);
        
        $data['user_id'] = $user->id;
        $data['submitted_at'] = now();

        // Upload documents
        if ($request->hasFile('government_id')) {
            $data['government_id_path'] = $this->uploadDocument($request->file('government_id'), 'government_id', $user->id);
        }
        
        if ($request->hasFile('selfie')) {
            $data['selfie_path'] = $this->uploadDocument($request->file('selfie'), 'selfie', $user->id);
        }
        
        if ($request->hasFile('proof_of_address')) {
            $data['proof_of_address_path'] = $this->uploadDocument($request->file('proof_of_address'), 'proof_of_address', $user->id);
        }

        // Upload business documents if KYB
        if ($request->verification_type === 'kyb') {
            if ($request->hasFile('certificate_of_incorporation')) {
                $data['certificate_of_incorporation_path'] = $this->uploadDocument($request->file('certificate_of_incorporation'), 'certificate_of_incorporation', $user->id);
            }
            
            if ($request->hasFile('business_bank_statement')) {
                $data['business_bank_statement_path'] = $this->uploadDocument($request->file('business_bank_statement'), 'business_bank_statement', $user->id);
            }
            
            if ($request->hasFile('business_address_proof')) {
                $data['business_address_proof_path'] = $this->uploadDocument($request->file('business_address_proof'), 'business_address_proof', $user->id);
            }
            
            if ($request->hasFile('tax_identification')) {
                $data['tax_identification_path'] = $this->uploadDocument($request->file('tax_identification'), 'tax_identification', $user->id);
            }
            
            if ($request->hasFile('ownership_list')) {
                $data['ownership_list_path'] = $this->uploadDocument($request->file('ownership_list'), 'ownership_list', $user->id);
            }
            
            if ($request->hasFile('signatory_id')) {
                $data['signatory_id_path'] = $this->uploadDocument($request->file('signatory_id'), 'signatory_id', $user->id);
            }
            
            if ($request->hasFile('signatory_selfie')) {
                $data['signatory_selfie_path'] = $this->uploadDocument($request->file('signatory_selfie'), 'signatory_selfie', $user->id);
            }
        }

        // Create or update KYC verification
        if ($existingKyc) {
            $existingKyc->update($data);
            $kycVerification = $existingKyc;
        } else {
            $kycVerification = KycVerification::create($data);
        }

        return redirect()->route('kyc')
            ->with('success', 'KYC verification submitted successfully! We will review your documents and get back to you within 24-48 hours.');
    }

    /**
     * Upload document to storage
     */
    private function uploadDocument($file, $type, $userId)
    {
        $filename = $type . '_' . $userId . '_' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('kyc_documents/' . $userId, $filename, 'public');
        return $path;
    }

    /**
     * Download document
     */
    public function downloadDocument($id, $type)
    {
        if (!Auth::check()) {
            return redirect('/auth');
        }

        $kycVerification = KycVerification::where('user_id', Auth::id())->findOrFail($id);
        
        $fieldMap = [
            'government_id' => 'government_id_path',
            'selfie' => 'selfie_path',
            'proof_of_address' => 'proof_of_address_path',
            'certificate_of_incorporation' => 'certificate_of_incorporation_path',
            'business_bank_statement' => 'business_bank_statement_path',
            'business_address_proof' => 'business_address_proof_path',
            'tax_identification' => 'tax_identification_path',
            'ownership_list' => 'ownership_list_path',
            'signatory_id' => 'signatory_id_path',
            'signatory_selfie' => 'signatory_selfie_path',
        ];

        if (!isset($fieldMap[$type]) || !$kycVerification->{$fieldMap[$type]}) {
            abort(404);
        }

        $filePath = $kycVerification->{$fieldMap[$type]};
        
        if (!Storage::disk('public')->exists($filePath)) {
            abort(404);
        }

        return Storage::disk('public')->download($filePath);
    }
}