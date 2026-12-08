@extends('layouts.admin_cms')

@section('header_title', 'Registration CMS')

@section('content')
    @php
        $registrationFields = $registrationFields ?? \App\Models\RegistrationField::where('name', '!=', 'interested_in')->orderBy('sort_order')->get();
        $regPageSettings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        $defaultNotesText = "Registration fee is non-refundable.\nThe fee is per delegate and includes GST.\nEach delegate is entitled to attend all conference sessions.\nAccommodation and travel expenses are not included in the registration fee.";
        $bannerTitle = $regPageSettings['banner_registration_title'] ?? 'REGISTRATION';
        $sectionTitle = $regPageSettings['reg_section_title'] ?? 'Registration Plans';
        $sectionSub = $regPageSettings['reg_section_sub'] ?? "Choose the appropriate registration tier to access the conference.\nSuper early-bird rates are currently active.";
        $procTitle = $regPageSettings['reg_proc_title'] ?? 'Registration Process of GOHC - 2026';
        $procSub = $regPageSettings['reg_proc_sub'] ?? 'Participation in GOHC 2026 is open only to registered delegates..';
        $procHeading = $regPageSettings['reg_proc_heading'] ?? 'Steps for Conference Registration';
        $stepItems = [];
        $stepMax = max(5, (int)($regPageSettings['reg_step_count'] ?? 5));
        for ($i = 1; $i <= $stepMax; $i++) {
            if (!empty($regPageSettings['reg_step_' . $i])) {
                $stepItems[] = $regPageSettings['reg_step_' . $i];
            }
        }
        $defaultTierNote = $regPageSettings['reg_tier_included_note'] ?? 'Registration includes conference kit, certificate, lunch and refreshment.';
        $tierFeatureItems = isset($regPageSettings['reg_tier_features_json'])
            ? (json_decode($regPageSettings['reg_tier_features_json'], true) ?: [])
            : ($defaultTierNote !== '' ? [$defaultTierNote] : []);
        $regTypeOptions = isset($regPageSettings['reg_type_options_json'])
            ? (json_decode($regPageSettings['reg_type_options_json'], true) ?: [])
            : [
                ['label' => $regPageSettings['reg_type_opt1_label'] ?? 'Participation', 'value' => 'Participation', 'flow' => 'none'],
                ['label' => $regPageSettings['reg_type_opt2_label'] ?? 'Presentation', 'value' => 'Presentation', 'flow' => 'presentation'],
                ['label' => $regPageSettings['reg_type_opt3_label'] ?? 'Distinguished Prizes', 'value' => 'Distinguished Prizes', 'flow' => 'prizes'],
            ];
        $regUploadBoxes = isset($regPageSettings['reg_upload_boxes_json'])
            ? (json_decode($regPageSettings['reg_upload_boxes_json'], true) ?: [])
            : [[
                'key' => 'id_card_file',
                'title' => $regPageSettings['reg_eligibility_label'] ?? 'Proof of Eligibility',
                'sub' => $regPageSettings['reg_eligibility_sub'] ?? 'Upload your Institutional ID Card',
                'prompt' => $regPageSettings['reg_eligibility_btn_text'] ?? 'Click to Upload ID Card',
                'hint' => $regPageSettings['reg_eligibility_hint'] ?? 'Supported formats: JPG, PNG, PDF (Max size: 5MB)',
                'required' => true,
            ]];
    @endphp

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
        <div>
            <h2 style="color: var(--admin-sidebar); font-size: 1.65rem; font-weight: 800; margin: 0 0 4px 0;">
                <i class="fa-solid fa-id-card" style="color: #00A896; margin-right: 8px;"></i> Registration CMS
            </h2>
            <p style="color: #64748b; font-size: 0.92rem; margin: 0;">Manage Registration Plans, Registration Process steps, Pricing Tiers, Scan to Pay QR, Form Labels, and Please Note — all in one place.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('registration') }}" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live Page
            </a>
            <button type="button" class="btn" onclick="openModal('addModal')" style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px;">
                <i class="fa-solid fa-plus"></i> Add Pricing Tier
            </button>
        </div>
    </div>

    @if(session('success'))
        <div style="background-color: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; font-weight: 600;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.2rem;"></i> {{ session('success') }}
        </div>
    @endif

    <!-- LIVE VISUAL PREVIEW (Matches /registration 1-to-1) -->
    @php
        $bannerImg = $regPageSettings['banner_registration_image'] ?? null;
        $notesPreviewArr = array_values(array_filter(array_map('trim', explode("\n", $regPageSettings['reg_notes_items'] ?? $defaultNotesText)), 'strlen'));
    @endphp
    <div style="background: #f8f9fa; border-radius: 20px; border: 2px solid #e2e8f0; overflow: hidden; box-shadow: 0 10px 35px rgba(15, 23, 42, 0.06); position: relative; margin-bottom: 30px;">
        <div style="position: absolute; top: 14px; right: 18px; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.4px; color: #00A896; background: rgba(255, 255, 255, 0.96); padding: 5px 14px; border-radius: 20px; border: 1px solid #b2dfdb; z-index: 10;">
            <i class="fa-solid fa-eye"></i> Live Visual Preview
        </div>

        <div style="background: {{ $bannerImg ? "linear-gradient(rgba(10, 25, 47, 0.7), rgba(10, 25, 47, 0.8)), url('" . asset($bannerImg) . "') center/cover no-repeat" : 'linear-gradient(135deg, #0a192f 0%, #0f172a 50%, #112240 100%)' }}; padding: 48px 20px; text-align: center; color: #ffffff;">
            <h1 style="text-transform: uppercase; font-size: 1.85rem; font-weight: 800; letter-spacing: 1.5px; color: #ffffff; margin: 0;">{{ $bannerTitle }}</h1>
        </div>

        <div style="padding: 28px 24px; max-width: 820px; margin: 0 auto; font-family: 'Poppins', sans-serif;">
            <!-- Dark Registration Plans Box Preview -->
            <div style="background: #0b1528; padding: 30px 22px; border-radius: 18px; color: #ffffff; text-align: center; margin-bottom: 24px; box-shadow: 0 12px 28px rgba(0,0,0,0.18);">
                <h2 style="font-size: 1.6rem; font-weight: 800; color: #ffffff; margin: 0 0 6px 0;">{{ $sectionTitle }}</h2>
                <p style="color: #94a3b8; font-size: 0.84rem; margin: 0 0 22px 0; line-height: 1.55;">{!! nl2br(e($sectionSub)) !!}</p>

                <!-- White Registration Process Card -->
                <div style="background: #ffffff; color: #1e3250; padding: 22px 24px; border-radius: 14px; text-align: left; margin-bottom: 24px;">
                    <h3 style="text-align: center; color: #1e3250; margin: 0 0 4px 0; font-size: 1.05rem; font-weight: 800;">{{ $procTitle }}</h3>
                    <p style="text-align: center; font-size: 0.82rem; color: #64748b; margin: 0 0 12px 0;">{{ $procSub }}</p>
                    <h4 style="text-align: center; color: #1e3250; font-size: 0.9rem; font-weight: 700; margin: 0 0 10px 0;">{{ $procHeading }}</h4>
                    <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
                        @foreach($stepItems as $stepText)
                            <li style="font-size: 0.8rem; color: #1e3250; font-style: italic; display: flex; gap: 8px;"><span style="font-weight: 700; font-style: normal;">*</span> <span>{{ $stepText }}</span></li>
                        @endforeach
                    </ul>
                    <div style="margin-top: 14px; border-top: 1px solid #d1e5f0; padding-top: 12px; font-size: 0.78rem; color: #475569; text-align: center;">
                        {!! $regPageSettings['reg_page_notice'] ?? '<strong>All fields are required.</strong> Payments (INR) are securely processed online. Confirmations are sent within 48 hours. For support: gohc2026@gmail.com.' !!}
                    </div>
                </div>

                <!-- Pricing Tiers Grid Preview (Matches Live UI 3-Col + OFFLINE/ONLINE + Included Note) -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; text-align: center;">
                    @foreach($fees->where('is_active', true) as $fPrev)
                        @php
                            $prevOffline = $fPrev->price_inr ?? '1,000';
                            $prevOnline = !empty($fPrev->price_online) ? $fPrev->price_online : '1,500';
                            $prevNote = $regPageSettings['reg_tier_included_note'] ?? 'Registration includes conference kit, certificate, lunch and refreshment.';
                        @endphp
                        <div style="background: #152238; border: {{ $fPrev->is_highlighted ? '2px solid #00A896' : '1px solid #233554' }}; border-radius: 14px; padding: 20px 14px 16px; position: relative; display: flex; flex-direction: column; justify-content: space-between;">
                            @if($fPrev->is_highlighted)
                                <div style="position: absolute; top: -11px; left: 50%; transform: translateX(-50%); background: #00A896; color: #fff; font-size: 0.62rem; font-weight: 800; padding: 2px 10px; border-radius: 14px; white-space: nowrap;">{{ $regPageSettings['reg_popular_badge'] ?? 'MOST POPULAR' }}</div>
                            @endif
                            <div>
                                <div style="font-weight: 700; font-size: 0.96rem; color: #fff; margin-bottom: 8px;">{{ $fPrev->category_name }}</div>
                                <div style="font-weight: 800; font-size: 1.45rem; color: #fff; margin-bottom: 12px;">₹{{ $prevOffline }} <span style="font-size: 0.68rem; color: #00A896; font-weight: 700;">INR</span></div>
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 12px;">
                                    <div style="background: #0d1726; padding: 5px 6px; border-radius: 5px; font-size: 0.7rem; color: #cbd5e1;">
                                        <span style="display: block; font-size: 0.56rem; color: #64748b; font-weight: 800;">OFFLINE</span>
                                        ₹{{ $prevOffline }} / $
                                    </div>
                                    <div style="background: #0d1726; padding: 5px 6px; border-radius: 5px; font-size: 0.7rem; color: #20c997;">
                                        <span style="display: block; font-size: 0.56rem; color: #64748b; font-weight: 800;">ONLINE</span>
                                        ₹{{ $prevOnline }} / $
                                    </div>
                                </div>
                            </div>
                            @if(count($tierFeatureItems) > 0)
                            <div style="font-size: 0.72rem; color: #94a3b8; display: flex; flex-direction: column; gap: 4px; text-align: left; line-height: 1.4; border-top: 1px solid #233554; padding-top: 10px;">
                                @foreach($tierFeatureItems as $tFeat)
                                    <div style="display: flex; align-items: flex-start; gap: 6px;">
                                        <i class="fa-solid fa-circle-check" style="color: #00A896; margin-top: 2px; flex-shrink: 0;"></i>
                                        <span>{{ $tFeat }}</span>
                                    </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Dynamic Form Fields Preview (Matches Live Grid) -->
            <div style="display: grid; grid-template-columns: repeat(12, 1fr); gap: 10px; margin-bottom: 16px;">
                @foreach($registrationFields as $rfPrev)
                    @php
                        $colRule = $rfPrev->grid_column === 'span 12' ? '1 / -1' : $rfPrev->grid_column;
                    @endphp
                    <div style="grid-column: {{ $colRule }}; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px 12px; font-size: 0.8rem; color: #64748b; display: flex; justify-content: space-between; align-items: center;">
                        <span>{{ $rfPrev->placeholder ?: $rfPrev->label }}</span>
                        @if($rfPrev->type === 'select')
                            <i class="fa-solid fa-chevron-down" style="font-size: 0.7rem; color: #0f172a;"></i>
                        @endif
                    </div>
                @endforeach
            </div>

            <!-- Registration Type Preview -->
            @if(count($regTypeOptions) > 0)
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 18px; margin-bottom: 16px;">
                <div style="font-weight: 700; color: #0f172a; font-size: 0.9rem; margin-bottom: 10px;">
                    {{ $regPageSettings['reg_type_label'] ?? 'Registration Type' }} <span style="color: #ef4444;">*</span>
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    @foreach($regTypeOptions as $rtPrev)
                        <div style="border: 1.5px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; font-size: 0.82rem; font-weight: 700; color: #0f172a; display: flex; align-items: center; gap: 8px; flex: 1; min-width: 150px;">
                            <span style="width: 14px; height: 14px; border: 1.5px solid #94a3b8; border-radius: 50%; display: inline-block;"></span>
                            <span>{{ $rtPrev['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Dynamic Upload Boxes Preview -->
            @foreach($regUploadBoxes as $uPrev)
            <div style="margin-bottom: 16px;">
                <div style="font-weight: 700; color: #0f172a; font-size: 0.86rem; margin-bottom: 6px;">
                    {{ $uPrev['title'] }}
                    @if(!empty($uPrev['sub']))
                        <span style="font-weight: 400; color: #64748b;">({{ $uPrev['sub'] }})</span>
                    @endif
                    @if(!empty($uPrev['required']))
                        <span style="color: #ef4444;">*</span>
                    @endif
                </div>
                <div style="border: 2px dashed #cbd5e1; border-radius: 10px; background: #ffffff; padding: 18px; text-align: center;">
                    <i class="fa-solid fa-id-card" style="font-size: 1.5rem; color: #00A896; margin-bottom: 4px;"></i>
                    <div style="font-weight: 700; color: #0f172a; font-size: 0.86rem;">{{ $uPrev['prompt'] ?? 'Click to Upload File' }}</div>
                    <div style="font-size: 0.74rem; color: #64748b;">{{ $uPrev['hint'] ?? 'Supported formats: JPG, PNG, PDF (Max size: 5MB)' }}</div>
                </div>
            </div>
            @endforeach

            <!-- Select Category List Preview -->
            <div style="margin-bottom: 20px;">
                <div style="text-align: center; margin-bottom: 10px;">
                    <div style="font-weight: 800; font-size: 1.15rem; color: #0f172a;">{{ $regPageSettings['reg_category_title'] ?? 'Select Category' }}</div>
                    <div style="font-size: 0.78rem; color: #64748b;">{{ $regPageSettings['reg_category_subtitle'] ?? 'Registration includes conference kit, certificate, lunch and refreshment.' }}</div>
                </div>
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach($fees->where('is_active', true) as $fCat)
                        <div style="display: flex; justify-content: space-between; align-items: center; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 10px; padding: 10px 14px;">
                            <div style="display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 0.86rem; color: #0f172a;">
                                <span style="width: 14px; height: 14px; border: 1.5px solid #94a3b8; border-radius: 50%; display: inline-block;"></span>
                                <span>{{ $fCat->category_name }}</span>
                            </div>
                            <strong style="color: #00A896; font-size: 0.9rem;">{{ number_format((int)str_replace(',', '', $fCat->price_inr)) }} INR</strong>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Scan to Pay Card Preview -->
            <div style="background: #0f172a; padding: 22px; border-radius: 12px; text-align: center; color: #ffffff; margin-bottom: 18px;">
                <div style="font-weight: 700; font-size: 0.98rem; margin-bottom: 12px;">{{ $regPageSettings['reg_qr_heading'] ?? 'Scan to Pay' }}</div>
                <div style="background: #ffffff; display: inline-block; padding: 10px; border-radius: 8px; margin-bottom: 10px;">
                    <img src="{{ asset($regPageSettings['reg_qr_image'] ?? 'images/payment_qr_final.png') }}" alt="QR Preview" style="max-height: 110px; display: block;">
                </div>
                <div style="font-size: 0.78rem; color: #94a3b8;">{{ $regPageSettings['reg_qr_link_label'] ?? 'OR Pay via Link:' }}</div>
                <div style="font-size: 0.8rem; color: #20c997; font-weight: 700; text-decoration: underline;">{{ $regPageSettings['reg_qr_link_url'] ?? 'https://u.payu.in/PAYUMN/IJZCzKXf5LTs' }}</div>
            </div>

            <!-- Payment Verification Preview -->
            <div style="background: #ffffff; border: 1.5px solid #d1e5f0; border-radius: 12px; padding: 18px 20px; margin-bottom: 14px;">
                <div style="font-weight: 800; font-size: 0.96rem; color: #0f172a; margin-bottom: 4px;">
                    <i class="fa-solid fa-file-invoice-dollar" style="color: #00A896; margin-right: 5px;"></i> {{ $regPageSettings['reg_pay_verify_title'] ?? 'Payment Verification' }}
                </div>
                <div style="font-size: 0.78rem; color: #64748b; margin-bottom: 12px;">{{ $regPageSettings['reg_pay_verify_sub'] ?? 'Please complete the payment using the QR code or link above, then enter your Transaction ID and upload the payment receipt.' }}</div>
                <div style="font-weight: 700; font-size: 0.8rem; color: #0f172a; margin-bottom: 4px;">{{ $regPageSettings['reg_txn_label'] ?? 'Transaction ID / Reference Number' }} <span style="color: #ef4444;">*</span></div>
                <div style="border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px; font-size: 0.78rem; color: #94a3b8; margin-bottom: 12px;">{{ $regPageSettings['reg_txn_placeholder'] ?? 'Enter UPI / Bank Reference / UTR Number' }}</div>
                <div style="font-weight: 700; font-size: 0.8rem; color: #0f172a; margin-bottom: 6px;">{{ $regPageSettings['reg_receipt_label'] ?? 'Payment Receipt / Screenshot' }} <span style="font-weight: 400; color: #64748b;">({{ $regPageSettings['reg_receipt_sub'] ?? 'Proof of completed transaction' }})</span></div>
                <div style="border: 2px dashed #00A896; border-radius: 10px; background: #f0fdfa; padding: 16px; text-align: center;">
                    <i class="fa-solid fa-receipt" style="font-size: 1.4rem; color: #00A896; margin-bottom: 4px;"></i>
                    <div style="font-weight: 700; color: #0f172a; font-size: 0.84rem;">{{ $regPageSettings['reg_receipt_btn_text'] ?? 'Click to Upload Payment Receipt' }}</div>
                    <div style="font-size: 0.74rem; color: #64748b;">{{ $regPageSettings['reg_receipt_hint'] ?? 'Supported formats: JPG, PNG, PDF (Max size: 5MB)' }}</div>
                </div>
            </div>

            <!-- Consent & Submit Preview -->
            <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 14px; font-size: 0.76rem; color: #475569; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
                <span style="width: 14px; height: 14px; border: 1.5px solid #94a3b8; border-radius: 3px; display: inline-block; flex-shrink: 0;"></span>
                <span>{!! $regPageSettings['reg_consent_text'] ?? 'By clicking "Proceed", I agree to the Privacy Policy, Terms & Conditions and Cancellation Policy.' !!}</span>
            </div>
            <div style="background: #00A896; color: #ffffff; padding: 11px; border-radius: 8px; font-weight: 700; font-size: 0.88rem; text-align: center; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 16px;">
                {{ $regPageSettings['reg_submit_btn_text'] ?? 'Submit Registration' }} <i class="fa-solid fa-paper-plane"></i>
            </div>

            <!-- Please Note Preview -->
            <div style="background: #f4f8fa; border: 1px solid #e1eef4; border-radius: 10px; padding: 18px 20px;">
                <div style="text-align: center; font-weight: 700; font-size: 0.96rem; color: #0f172a; margin-bottom: 10px;">{{ $regPageSettings['reg_notes_title'] ?? 'Please Note :' }}</div>
                <ul style="padding-left: 18px; margin: 0; font-size: 0.8rem; color: #334155; line-height: 1.6;">
                    @foreach($notesPreviewArr as $nLine)
                        <li>{{ $nLine }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- SECTION A: PRICING TIERS TABLE -->
    <div class="card" style="margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid var(--admin-border);">
            <h3 style="color: var(--admin-sidebar); font-size: 1.25rem; font-weight: 800; margin: 0;">
                <i class="fa-solid fa-tags" style="color: #00A896; margin-right: 6px;"></i> 1. Pricing Plans &amp; Categories ({{ count($fees) }})
            </h3>
            <button type="button" class="btn" onclick="openModal('addModal')" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; font-size: 0.88rem;">
                <i class="fa-solid fa-plus"></i> Add New Plan
            </button>
        </div>
        @if(count($fees) > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0; text-align: left; white-space: nowrap;">
                    <thead>
                        <tr style="background-color: #f8fafc;">
                            <th style="padding: 14px 16px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.8rem; text-transform: uppercase;">Order</th>
                            <th style="padding: 14px 16px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.8rem; text-transform: uppercase;">Category Name</th>
                            <th style="padding: 14px 16px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.8rem; text-transform: uppercase;">Offline (INR)</th>
                            <th style="padding: 14px 16px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.8rem; text-transform: uppercase;">Online (INR)</th>
                            <th style="padding: 14px 16px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.8rem; text-transform: uppercase;">Status</th>
                            <th style="padding: 14px 16px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.8rem; text-transform: uppercase; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fees as $fee)
                            <tr style="border-bottom: 1px solid var(--admin-border);" onmouseover="this.style.backgroundColor='#f8fafc';" onmouseout="this.style.backgroundColor='transparent';">
                                <td style="padding: 14px 16px; color: #64748b; font-weight: 600; border-bottom: 1px solid var(--admin-border);">{{ $fee->sort_order }}</td>
                                <td style="padding: 14px 16px; font-weight: 700; color: #0f172a; border-bottom: 1px solid var(--admin-border);">
                                    {{ $fee->category_name }}
                                    @if($fee->is_highlighted)
                                        <span style="margin-left: 8px; background: #fffbeb; color: #d97706; padding: 3px 9px; border-radius: 20px; font-size: 0.72rem; text-transform: uppercase; border: 1px solid #fde68a; font-weight: 700;"><i class="fa-solid fa-star"></i> Highlighted</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 16px; color: var(--admin-primary); font-weight: 700; border-bottom: 1px solid var(--admin-border);">₹{{ number_format((int)str_replace(',', '', $fee->price_inr)) }}</td>
                                <td style="padding: 14px 16px; color: #0d9488; font-weight: 700; border-bottom: 1px solid var(--admin-border);">{{ !empty($fee->price_online) ? '₹' . number_format((int)str_replace(',', '', $fee->price_online)) : '—' }}</td>
                                <td style="padding: 14px 16px; border-bottom: 1px solid var(--admin-border);">
                                    @if($fee->is_active)
                                        <span style="background: #ecfccb; color: #4d7c0f; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 700;">Active</span>
                                    @else
                                        <span style="background: #fee2e2; color: #b91c1c; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 700;">Disabled</span>
                                    @endif
                                </td>
                                <td style="padding: 14px 16px; border-bottom: 1px solid var(--admin-border); text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <button type="button" class="btn" style="background: #e2e8f0; color: #334155; padding: 6px 14px; border-radius: 6px; font-size: 0.85rem;" onclick='openEditModal(@json($fee))'>
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.fees.delete', $fee->id) }}" onsubmit="return confirm('Delete this plan?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn" style="background: #fee2e2; color: #ef4444; padding: 6px 10px; border-radius: 6px; font-size: 0.85rem;">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="text-align: center; color: #94a3b8; padding: 24px;">No fee plans created yet.</p>
        @endif
    </div>

    <!-- SECTION B: REGISTRATION FORM FIELDS BUILDER (Add / Edit / Delete) -->
    <div class="card" style="margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid var(--admin-border); flex-wrap: wrap; gap: 10px;">
            <div>
                <h3 style="color: var(--admin-sidebar); font-size: 1.25rem; font-weight: 800; margin: 0 0 3px 0;">
                    <i class="fa-solid fa-table-list" style="color: #00A896; margin-right: 6px;"></i> 2. Form Fields Builder ({{ count($registrationFields) }} Active Inputs)
                </h3>
                <p style="color: #64748b; font-size: 0.85rem; margin: 0;">Customize placeholders, dropdown options (e.g. Mr., Ms., Dr., Prof.), field types, widths, or add/delete form fields.</p>
            </div>
            <button type="button" class="btn" onclick="openModal('addFieldModal')" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; font-size: 0.88rem;">
                <i class="fa-solid fa-plus"></i> Add Form Field
            </button>
        </div>

        @if(count($registrationFields) > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0; text-align: left; white-space: nowrap;">
                    <thead>
                        <tr style="background-color: #f8fafc;">
                            <th style="padding: 12px 14px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.78rem; text-transform: uppercase;">Order</th>
                            <th style="padding: 12px 14px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.78rem; text-transform: uppercase;">Label / Key</th>
                            <th style="padding: 12px 14px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.78rem; text-transform: uppercase;">Type</th>
                            <th style="padding: 12px 14px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.78rem; text-transform: uppercase;">Placeholder / Options</th>
                            <th style="padding: 12px 14px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.78rem; text-transform: uppercase;">Width</th>
                            <th style="padding: 12px 14px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.78rem; text-transform: uppercase; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($registrationFields as $rf)
                            <tr>
                                <td style="padding: 12px 14px; color: #64748b; font-weight: 600; border-bottom: 1px solid var(--admin-border);">{{ $rf->sort_order }}</td>
                                <td style="padding: 12px 14px; border-bottom: 1px solid var(--admin-border);">
                                    <div style="font-weight: 700; color: #0f172a;">{{ $rf->label }} @if($rf->is_required)<span style="color: #ef4444;">*</span>@endif</div>
                                    <div style="font-size: 0.75rem; color: #64748b; font-family: monospace;">{{ $rf->name }}</div>
                                </td>
                                <td style="padding: 12px 14px; border-bottom: 1px solid var(--admin-border);">
                                    <span style="background: #e0f2fe; color: #0369a1; padding: 3px 9px; border-radius: 6px; font-size: 0.76rem; font-weight: 700;">{{ $rf->type }}</span>
                                </td>
                                <td style="padding: 12px 14px; border-bottom: 1px solid var(--admin-border); max-width: 260px; overflow: hidden; text-overflow: ellipsis; color: #475569; font-size: 0.88rem;">
                                    {{ $rf->placeholder }}
                                    @if($rf->type === 'select' && is_array($rf->options))
                                        <div style="font-size: 0.74rem; color: #0d9488; font-weight: 600;">Options: {{ implode(', ', $rf->options) }}</div>
                                    @endif
                                </td>
                                <td style="padding: 12px 14px; border-bottom: 1px solid var(--admin-border); color: #64748b; font-size: 0.85rem;">{{ $rf->grid_column }}</td>
                                <td style="padding: 12px 14px; border-bottom: 1px solid var(--admin-border); text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <button type="button" class="btn" style="background: #e2e8f0; color: #334155; padding: 6px 12px; border-radius: 6px; font-size: 0.82rem;" onclick='openEditFieldModal(@json($rf))'>
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.reg_fields.delete', $rf->id) }}" onsubmit="return confirm('Delete this form field?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn" style="background: #fee2e2; color: #ef4444; padding: 6px 10px; border-radius: 6px; font-size: 0.82rem;">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- UNIFIED REGISTRATION PAGE CONTENT FORM -->
    <form method="POST" action="{{ route('admin.settings.registration.update') }}" enctype="multipart/form-data">
        @csrf

        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- 3. Banner & Plans Header -->
            <div class="card" style="padding: 26px;">
                <h3 style="color: var(--admin-sidebar); font-size: 1.2rem; font-weight: 800; margin: 0 0 18px 0; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border);">
                    <i class="fa-solid fa-heading" style="color: #00A896; margin-right: 6px;"></i> 3. Page Banner &amp; Registration Plans Header
                </h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                    <div>
                        <label class="form-label">Page Banner Title</label>
                        <input type="text" name="banner_registration_title" class="form-control" value="{{ $bannerTitle }}">
                    </div>
                    <div>
                        <label class="form-label">Registration Plans Heading</label>
                        <input type="text" name="reg_section_title" class="form-control" value="{{ $sectionTitle }}">
                    </div>
                    <div>
                        <label class="form-label">Highlighted Plan Badge</label>
                        <input type="text" name="reg_popular_badge" class="form-control" value="{{ $regPageSettings['reg_popular_badge'] ?? 'MOST POPULAR' }}">
                    </div>
                    <div>
                        <label class="form-label">Banner Background Image (Optional)</label>
                        <input type="file" name="banner_registration_image" class="form-control" accept="image/*">
                        @if(!empty($bannerImg))
                            <div style="margin-top: 8px; display: flex; align-items: center; gap: 10px;">
                                <img src="{{ asset($bannerImg) }}" alt="Banner" style="height: 42px; border-radius: 6px; border: 1px solid #cbd5e1;">
                                <label style="font-size: 0.8rem; color: #dc2626; font-weight: 700; display: flex; align-items: center; gap: 5px; cursor: pointer;">
                                    <input type="checkbox" name="remove_banner_registration_image" value="1"> Remove Image
                                </label>
                            </div>
                        @endif
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Plans Subtitle</label>
                        <textarea name="reg_section_sub" rows="2" class="form-control">{{ $sectionSub }}</textarea>
                    </div>
                    <div style="grid-column: 1 / -1; border-top: 1px dashed #cbd5e1; padding-top: 16px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                            <div>
                                <label class="form-label" style="margin-bottom: 2px;">Tier Card Included Highlights (Add / Edit / Delete CRUD)</label>
                                <small style="color: #64748b;">Each highlight line appears with a green check icon at the bottom of all Pricing Tier cards.</small>
                            </div>
                            <button type="button" onclick="addTierFeatureRow()" style="background: #e6fffa; color: #0d9488; border: 1.5px solid #99f6e4; padding: 7px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                                <i class="fa-solid fa-plus"></i> Add Highlight
                            </button>
                        </div>
                        <input type="hidden" name="reg_tier_features_submitted" value="1">
                        <div id="tier-features-wrapper" style="display: flex; flex-direction: column; gap: 8px;">
                            @foreach($tierFeatureItems as $tfIdx => $tfText)
                                <div class="tier-feature-row" style="display: flex; align-items: center; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 12px;">
                                    <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 3px 9px; border-radius: 999px;">#{{ $tfIdx + 1 }}</span>
                                    <input type="text" name="reg_tier_features[]" class="form-control" value="{{ $tfText }}" style="flex: 1;" required>
                                    <button type="button" onclick="this.closest('.tier-feature-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 34px; height: 34px; border-radius: 8px; cursor: pointer; flex-shrink: 0;" title="Delete highlight">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Registration Process Box & Dynamic Steps CRUD -->
            <div class="card" style="padding: 26px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border); flex-wrap: wrap; gap: 10px;">
                    <h3 style="color: var(--admin-sidebar); font-size: 1.2rem; font-weight: 800; margin: 0;">
                        <i class="fa-solid fa-list-check" style="color: #00A896; margin-right: 6px;"></i> 4. Registration Process Box &amp; Steps (Dynamic CRUD)
                    </h3>
                    <button type="button" onclick="addRegStepRow()" style="background: #e6fffa; color: #0d9488; border: 1.5px solid #99f6e4; padding: 7px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                        <i class="fa-solid fa-plus"></i> Add Step
                    </button>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 18px;">
                    <div>
                        <label class="form-label">Process Box Main Title</label>
                        <input type="text" name="reg_proc_title" class="form-control" value="{{ $procTitle }}">
                    </div>
                    <div>
                        <label class="form-label">Process Subtitle Note</label>
                        <input type="text" name="reg_proc_sub" class="form-control" value="{{ $procSub }}">
                    </div>
                    <div>
                        <label class="form-label">Steps Subheading</label>
                        <input type="text" name="reg_proc_heading" class="form-control" value="{{ $procHeading }}">
                    </div>
                </div>

                <input type="hidden" name="reg_steps_submitted" value="1">
                <div id="reg-steps-wrapper" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 18px;">
                    @foreach($stepItems as $sIdx => $stepText)
                        <div class="reg-step-item" style="display: flex; align-items: flex-start; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 12px;">
                            <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.78rem; padding: 4px 10px; border-radius: 999px; margin-top: 4px;">#{{ $sIdx + 1 }}</span>
                            <textarea name="reg_steps[]" rows="2" class="form-control" style="flex: 1; resize: vertical;" required>{{ $stepText }}</textarea>
                            <button type="button" onclick="this.closest('.reg-step-item').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 36px; height: 36px; border-radius: 8px; cursor: pointer; flex-shrink: 0;" title="Delete step">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <div>
                    <label class="form-label">Process Box Bottom Support Notice (HTML allowed)</label>
                    <input type="text" name="reg_page_notice" class="form-control" value="{{ $regPageSettings['reg_page_notice'] ?? '<strong>All fields are required.</strong> Payments (INR) are securely processed online. Confirmations are sent within 48 hours. For support: <a href="mailto:gohc2026@gmail.com" style="color: var(--teal-accent); font-weight: 600;">gohc2026@gmail.com</a>.' }}">
                </div>
            </div>

            <!-- 5. Form Labels, Upload Dropzones & Select Category (Dynamic Box CRUD) -->
            <div class="card" style="padding: 26px;">
                <h3 style="color: var(--admin-sidebar); font-size: 1.2rem; font-weight: 800; margin: 0 0 18px 0; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border);">
                    <i class="fa-solid fa-rectangle-list" style="color: #00A896; margin-right: 6px;"></i> 5. Registration Type Options, Upload Boxes &amp; Category Section
                </h3>

                <!-- 5a. Registration Type Options CRUD -->
                <div style="margin-bottom: 22px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <label class="form-label" style="margin-bottom: 2px;">Registration Type Heading &amp; Dynamic Option Boxes</label>
                            <small style="color: #64748b;">Add, rename, assign form flow, or delete Registration Type radio boxes.</small>
                        </div>
                        <button type="button" onclick="addRegTypeBoxRow()" style="background: #e6fffa; color: #0d9488; border: 1.5px solid #99f6e4; padding: 7px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                            <i class="fa-solid fa-plus"></i> Add Type Box
                        </button>
                    </div>

                    <div class="form-group" style="margin-bottom: 12px; max-width: 360px;">
                        <input type="text" name="reg_type_label" class="form-control" value="{{ $regPageSettings['reg_type_label'] ?? 'Registration Type' }}" placeholder="Registration Type Heading">
                    </div>

                    <input type="hidden" name="reg_type_options_submitted" value="1">
                    <div id="reg-type-options-wrapper" style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($regTypeOptions as $rtIdx => $rtOpt)
                            <div class="reg-type-crud-row" style="display: grid; grid-template-columns: auto 1.4fr 1.2fr auto; gap: 10px; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 12px;">
                                <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 4px 10px; border-radius: 999px;">#{{ $rtIdx + 1 }}</span>
                                <input type="text" name="reg_type_opt_labels[]" class="form-control" value="{{ $rtOpt['label'] }}" placeholder="Option Label" required>
                                <input type="hidden" name="reg_type_opt_values[]" value="{{ $rtOpt['value'] ?? $rtOpt['label'] }}">
                                <select name="reg_type_opt_flows[]" class="form-control">
                                    <option value="none" {{ ($rtOpt['flow'] ?? 'none') === 'none' ? 'selected' : '' }}>Standard Selection</option>
                                    <option value="presentation" {{ ($rtOpt['flow'] ?? '') === 'presentation' ? 'selected' : '' }}>Show Presentation &amp; Abstract Flow</option>
                                    <option value="prizes" {{ ($rtOpt['flow'] ?? '') === 'prizes' ? 'selected' : '' }}>Show Distinguished Prizes Flow</option>
                                </select>
                                <button type="button" onclick="this.closest('.reg-type-crud-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 36px; height: 36px; border-radius: 8px; cursor: pointer;" title="Delete option box">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 5b. Upload Dropzone Boxes CRUD -->
                <div style="border-top: 1px dashed #cbd5e1; padding-top: 18px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <label class="form-label" style="margin-bottom: 2px;">Document Upload Boxes (Add / Edit / Delete CRUD)</label>
                            <small style="color: #64748b;">Manage Proof of Eligibility (ID Card) and add or delete extra file upload dropzones.</small>
                        </div>
                        <button type="button" onclick="addUploadBoxRow()" style="background: #e6fffa; color: #0d9488; border: 1.5px solid #99f6e4; padding: 7px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                            <i class="fa-solid fa-plus"></i> Add Upload Box
                        </button>
                    </div>

                    <input type="hidden" name="reg_upload_boxes_submitted" value="1">
                    <div id="reg-upload-boxes-wrapper" style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($regUploadBoxes as $ubIdx => $uBox)
                            <div class="upload-box-crud-row" style="background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 14px 16px;">
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                    <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.78rem; padding: 4px 11px; border-radius: 999px;">
                                        <i class="fa-solid fa-file-arrow-up"></i> Upload Box #{{ $ubIdx + 1 }}
                                    </span>
                                    <button type="button" onclick="this.closest('.upload-box-crud-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 11px; border-radius: 6px; font-weight: 700; font-size: 0.78rem; cursor: pointer;">
                                        <i class="fa-solid fa-trash-can"></i> Delete Box
                                    </button>
                                </div>
                                <input type="hidden" name="reg_upload_keys[]" value="{{ $uBox['key'] ?? ('custom_upload_' . ($ubIdx + 1)) }}">
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 10px;">
                                    <div>
                                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Box Title *</label>
                                        <input type="text" name="reg_upload_titles[]" class="form-control" value="{{ $uBox['title'] }}" required>
                                    </div>
                                    <div>
                                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Subtitle Note</label>
                                        <input type="text" name="reg_upload_subs[]" class="form-control" value="{{ $uBox['sub'] ?? '' }}" placeholder="e.g. Upload your Institutional ID Card">
                                    </div>
                                    <div>
                                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Dropzone Prompt</label>
                                        <input type="text" name="reg_upload_prompts[]" class="form-control" value="{{ $uBox['prompt'] ?? 'Click to Upload File' }}">
                                    </div>
                                    <div>
                                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Format Hint</label>
                                        <input type="text" name="reg_upload_hints[]" class="form-control" value="{{ $uBox['hint'] ?? 'Supported formats: JPG, PNG, PDF (Max size: 5MB)' }}">
                                    </div>
                                    <div>
                                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Required</label>
                                        <select name="reg_upload_reqs[]" class="form-control">
                                            <option value="1" {{ !empty($uBox['required']) ? 'selected' : '' }}>Required</option>
                                            <option value="0" {{ empty($uBox['required']) ? 'selected' : '' }}>Optional</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 5c. Conditional Presentation & Prizes Labels + Category Header -->
                <div style="border-top: 1px dashed #cbd5e1; padding-top: 16px; margin-bottom: 18px; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                    <div>
                        <label class="form-label">Presentation Type Label</label>
                        <input type="text" name="reg_pres_type_label" class="form-control" value="{{ $regPageSettings['reg_pres_type_label'] ?? 'Select Presentation Type' }}">
                    </div>
                    <div>
                        <label class="form-label">Conference Track Label</label>
                        <input type="text" name="reg_pres_track_label" class="form-control" value="{{ $regPageSettings['reg_pres_track_label'] ?? 'Select Conference Track' }}">
                    </div>
                    <div>
                        <label class="form-label">Abstract Field Title</label>
                        <input type="text" name="reg_abstract_label" class="form-control" value="{{ $regPageSettings['reg_abstract_label'] ?? 'Abstract Document' }}">
                    </div>
                    <div>
                        <label class="form-label">Abstract Upload Prompt</label>
                        <input type="text" name="reg_abstract_btn_label" class="form-control" value="{{ $regPageSettings['reg_abstract_btn_label'] ?? 'Select & Upload Abstract Document' }}">
                    </div>
                    <div>
                        <label class="form-label">Abstract Format Hint</label>
                        <input type="text" name="reg_abstract_hint" class="form-control" value="{{ $regPageSettings['reg_abstract_hint'] ?? 'Supported formats: DOC, DOCX, PDF (Max size: 5MB)' }}">
                    </div>
                    <div>
                        <label class="form-label">Distinguished Prize Select Label</label>
                        <input type="text" name="reg_prize_select_label" class="form-control" value="{{ $regPageSettings['reg_prize_select_label'] ?? 'Select Distinguished Prize' }}">
                    </div>
                </div>

                <div style="border-top: 1px dashed #cbd5e1; padding-top: 16px; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                    <div>
                        <label class="form-label">Select Category Heading</label>
                        <input type="text" name="reg_category_title" class="form-control" value="{{ $regPageSettings['reg_category_title'] ?? 'Select Category' }}">
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Select Category Subtitle</label>
                        <input type="text" name="reg_category_subtitle" class="form-control" value="{{ $regPageSettings['reg_category_subtitle'] ?? 'Registration includes conference kit, certificate, lunch and refreshment.' }}">
                    </div>
                </div>
            </div>

            <!-- 6. Scan to Pay, Payment Verification & Please Note (CRUD) -->
            <div class="card" style="padding: 26px;">
                <h3 style="color: var(--admin-sidebar); font-size: 1.2rem; font-weight: 800; margin: 0 0 18px 0; padding-bottom: 10px; border-bottom: 1px solid var(--admin-border);">
                    <i class="fa-solid fa-qrcode" style="color: #00A896; margin-right: 6px;"></i> 6. Scan to Pay, Payment Verification &amp; Please Note
                </h3>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
                    <div>
                        <label class="form-label">QR Section Heading</label>
                        <input type="text" name="reg_qr_heading" class="form-control" value="{{ $regPageSettings['reg_qr_heading'] ?? 'Scan to Pay' }}">
                    </div>
                    <div>
                        <label class="form-label">Pay Link Label</label>
                        <input type="text" name="reg_qr_link_label" class="form-control" value="{{ $regPageSettings['reg_qr_link_label'] ?? 'OR Pay via Link:' }}">
                    </div>
                    <div>
                        <label class="form-label">Online Payment URL (PayU)</label>
                        <input type="text" name="reg_qr_link_url" class="form-control" value="{{ $regPageSettings['reg_qr_link_url'] ?? 'https://u.payu.in/PAYUMN/IJZCzKXf5LTs' }}">
                    </div>
                    <div>
                        <label class="form-label">Payment QR Code Image</label>
                        <input type="file" name="reg_qr_image" class="form-control" accept="image/*">
                        <div style="margin-top: 8px;">
                            <img src="{{ asset($regPageSettings['reg_qr_image'] ?? 'images/payment_qr_final.png') }}" alt="Payment QR" style="max-height: 75px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 3px; background: #fff;">
                        </div>
                    </div>
                </div>

                <div style="border-top: 1px dashed #cbd5e1; padding-top: 18px; margin-bottom: 18px; display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                    <div>
                        <label class="form-label">Payment Verification Title</label>
                        <input type="text" name="reg_pay_verify_title" class="form-control" value="{{ $regPageSettings['reg_pay_verify_title'] ?? 'Payment Verification' }}">
                    </div>
                    <div>
                        <label class="form-label">Transaction ID Label</label>
                        <input type="text" name="reg_txn_label" class="form-control" value="{{ $regPageSettings['reg_txn_label'] ?? 'Transaction ID / Reference Number' }}">
                    </div>
                    <div>
                        <label class="form-label">Transaction ID Placeholder</label>
                        <input type="text" name="reg_txn_placeholder" class="form-control" value="{{ $regPageSettings['reg_txn_placeholder'] ?? 'Enter UPI / Bank Reference / UTR Number' }}">
                    </div>
                    <div>
                        <label class="form-label">Receipt Upload Label</label>
                        <input type="text" name="reg_receipt_label" class="form-control" value="{{ $regPageSettings['reg_receipt_label'] ?? 'Payment Receipt / Screenshot' }}">
                    </div>
                    <div>
                        <label class="form-label">Receipt Subtitle Note</label>
                        <input type="text" name="reg_receipt_sub" class="form-control" value="{{ $regPageSettings['reg_receipt_sub'] ?? 'Proof of completed transaction' }}">
                    </div>
                    <div>
                        <label class="form-label">Receipt Upload Prompt</label>
                        <input type="text" name="reg_receipt_btn_text" class="form-control" value="{{ $regPageSettings['reg_receipt_btn_text'] ?? 'Click to Upload Payment Receipt' }}">
                    </div>
                    <div>
                        <label class="form-label">Receipt Format Hint</label>
                        <input type="text" name="reg_receipt_hint" class="form-control" value="{{ $regPageSettings['reg_receipt_hint'] ?? 'Supported formats: JPG, PNG, PDF (Max size: 5MB)' }}">
                    </div>
                    <div>
                        <label class="form-label">Submit Button Text</label>
                        <input type="text" name="reg_submit_btn_text" class="form-control" value="{{ $regPageSettings['reg_submit_btn_text'] ?? 'Submit Registration' }}">
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Payment Verification Description</label>
                        <input type="text" name="reg_pay_verify_sub" class="form-control" value="{{ $regPageSettings['reg_pay_verify_sub'] ?? 'Please complete the payment using the QR code or link above, then enter your Transaction ID and upload the payment receipt.' }}">
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <label class="form-label">Consent Checkbox Text (HTML allowed)</label>
                        <input type="text" name="reg_consent_text" class="form-control" value="{{ $regPageSettings['reg_consent_text'] ?? 'By clicking \"Proceed\", I agree to the <a href=\"#\" style=\"color: var(--teal-accent); font-weight: 600;\">Privacy Policy</a>, <a href=\"#\" style=\"color: var(--teal-accent); font-weight: 600;\">Terms & Conditions</a> and <a href=\"#\" style=\"color: var(--teal-accent); font-weight: 600;\">Cancellation Policy</a>.' }}">
                    </div>
                </div>

                <div style="border-top: 1px dashed #cbd5e1; padding-top: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <label class="form-label" style="margin-bottom: 2px;">Please Note Heading &amp; Dynamic Notes List (Add / Edit / Delete CRUD)</label>
                            <small style="color: #64748b;">Add, edit, or delete individual bullet notes displayed in the bottom Please Note card.</small>
                        </div>
                        <button type="button" onclick="addRegNoteRow()" style="background: #e6fffa; color: #0d9488; border: 1.5px solid #99f6e4; padding: 7px 14px; border-radius: 8px; font-weight: 700; font-size: 0.85rem; cursor: pointer;">
                            <i class="fa-solid fa-plus"></i> Add Note
                        </button>
                    </div>
                    <div class="form-group">
                        <input type="text" name="reg_notes_title" class="form-control" value="{{ $regPageSettings['reg_notes_title'] ?? 'Please Note :' }}" placeholder="Please Note :">
                    </div>
                    <input type="hidden" name="reg_notes_submitted" value="1">
                    <div id="reg-notes-wrapper" style="display: flex; flex-direction: column; gap: 8px;">
                        @foreach($notesPreviewArr as $nIdx => $nLine)
                            <div class="reg-note-row" style="display: flex; align-items: center; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 12px;">
                                <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 3px 9px; border-radius: 999px;">#{{ $nIdx + 1 }}</span>
                                <input type="text" name="reg_notes_list[]" class="form-control" value="{{ $nLine }}" style="flex: 1;" required>
                                <button type="button" onclick="this.closest('.reg-note-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 34px; height: 34px; border-radius: 8px; cursor: pointer; flex-shrink: 0;" title="Delete note">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div style="text-align: right; margin-top: 24px;">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #00A896, #028090); color: #ffffff; padding: 13px 32px; border-radius: 10px; font-weight: 800; font-size: 1rem; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(0, 168, 150, 0.35);">
                        <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save All Registration Settings
                    </button>
                </div>
            </div>

        </div>
    </form>

    <!-- Modals -->
    <style>
        .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(17, 35, 64, 0.7); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
        .modal-container { background: #fff; border-radius: 12px; width: 90%; max-width: 600px; box-shadow: 0 25px 50px rgba(0,0,0,0.15); animation: slideUp 0.3s ease; overflow: hidden;}
        .modal-header { padding: 20px 25px; border-bottom: 1px solid var(--admin-border); display: flex; justify-content: space-between; align-items: center; background: var(--admin-sidebar); color: #fff; }
        .modal-body { padding: 30px; max-height: 70vh; overflow-y: auto;}
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; color: var(--admin-sidebar); margin-bottom: 8px; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 10px 15px; border: 1px solid var(--admin-border); border-radius: 8px; font-family: 'Poppins', sans-serif; font-size: 0.95rem; }
        .checkbox-group { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
    </style>

    <!-- Add Modal -->
    <div class="modal-overlay" id="addModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 1.2rem;">Add Pricing Plan</h3>
                <button onclick="closeModal('addModal')" style="background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.fees.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" class="form-control" required placeholder="e.g. Student, Regular, VIP">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">Offline Price (INR)</label>
                            <input type="text" name="price_inr" class="form-control" required placeholder="e.g. 650">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Online Price (INR)</label>
                            <input type="text" name="price_online" class="form-control" placeholder="e.g. 1000">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Features (One per line)</label>
                        <textarea name="features" class="form-control" rows="5" required placeholder="Conference Kit&#10;Lunch & Refreshments&#10;Certificate"></textarea>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="is_active" id="active1" value="1" checked>
                        <label for="active1" style="color: var(--admin-text); font-size: 0.95rem;">Active (Visible on frontend)</label>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="is_highlighted" id="highlight1" value="1">
                        <label for="highlight1" style="color: var(--admin-text); font-size: 0.95rem;">Highlight Card (Premium Styling)</label>
                    </div>
                </div>
                <div style="padding: 20px 30px; border-top: 1px solid var(--admin-border); text-align: right; background: #f8fafc;">
                    <button type="button" class="btn" style="background: #e2e8f0; color: #475569; margin-right: 10px;" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn">Save Plan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 1.2rem;">Edit Pricing Plan</h3>
                <button onclick="closeModal('editModal')" style="background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="category_name" id="edit_name" class="form-control" required>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">Offline Price (INR)</label>
                            <input type="text" name="price_inr" id="edit_price" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Online Price (INR)</label>
                            <input type="text" name="price_online" id="edit_price_online" class="form-control">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="edit_sort" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Features (One per line)</label>
                        <textarea name="features" id="edit_features" class="form-control" rows="5" required></textarea>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="is_active" id="edit_active" value="1">
                        <label for="edit_active" style="color: var(--admin-text); font-size: 0.95rem;">Active (Visible on frontend)</label>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="is_highlighted" id="edit_highlight" value="1">
                        <label for="edit_highlight" style="color: var(--admin-text); font-size: 0.95rem;">Highlight Card (Premium Styling)</label>
                    </div>
                </div>
                <div style="padding: 20px 30px; border-top: 1px solid var(--admin-border); text-align: right; background: #f8fafc;">
                    <button type="button" class="btn" style="background: #e2e8f0; color: #475569; margin-right: 10px;" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="btn">Update Plan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) { document.getElementById(id).style.display = 'flex'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }
        
        function openEditModal(fee) {
            document.getElementById('editForm').action = '/admin/fees/' + fee.id;
            document.getElementById('edit_name').value = fee.category_name;
            document.getElementById('edit_price').value = fee.price_inr;
            document.getElementById('edit_price_online').value = fee.price_online || '';
            document.getElementById('edit_sort').value = fee.sort_order;
            
            let features = JSON.parse(fee.features);
            document.getElementById('edit_features').value = features ? features.join('\n') : '';
            
            document.getElementById('edit_active').checked = fee.is_active ? true : false;
            document.getElementById('edit_highlight').checked = fee.is_highlighted ? true : false;
            
            openModal('editModal');
        }

        function addRegStepRow() {
            const wrapper = document.getElementById('reg-steps-wrapper');
            const idx = wrapper.querySelectorAll('.reg-step-item').length + 1;
            const row = document.createElement('div');
            row.className = 'reg-step-item';
            row.style.cssText = 'display: flex; align-items: flex-start; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 12px;';
            row.innerHTML = `
                <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.78rem; padding: 4px 10px; border-radius: 999px; margin-top: 4px;">#${idx}</span>
                <textarea name="reg_steps[]" rows="2" class="form-control" style="flex: 1; resize: vertical;" placeholder="Enter registration step..." required></textarea>
                <button type="button" onclick="this.closest('.reg-step-item').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 36px; height: 36px; border-radius: 8px; cursor: pointer; flex-shrink: 0;" title="Delete step">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            `;
            wrapper.appendChild(row);
            row.querySelector('textarea').focus();
        }

        function addTierFeatureRow() {
            const wrapper = document.getElementById('tier-features-wrapper');
            const idx = wrapper.querySelectorAll('.tier-feature-row').length + 1;
            const row = document.createElement('div');
            row.className = 'tier-feature-row';
            row.style.cssText = 'display: flex; align-items: center; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 12px;';
            row.innerHTML = `
                <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 3px 9px; border-radius: 999px;">#${idx}</span>
                <input type="text" name="reg_tier_features[]" class="form-control" value="" style="flex: 1;" placeholder="Enter included highlight..." required>
                <button type="button" onclick="this.closest('.tier-feature-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 34px; height: 34px; border-radius: 8px; cursor: pointer; flex-shrink: 0;" title="Delete highlight">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            `;
            wrapper.appendChild(row);
            row.querySelector('input').focus();
        }

        function addRegTypeBoxRow() {
            const wrapper = document.getElementById('reg-type-options-wrapper');
            const idx = wrapper.querySelectorAll('.reg-type-crud-row').length + 1;
            const row = document.createElement('div');
            row.className = 'reg-type-crud-row';
            row.style.cssText = 'display: grid; grid-template-columns: auto 1.4fr 1.2fr auto; gap: 10px; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 12px;';
            row.innerHTML = `
                <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 4px 10px; border-radius: 999px;">#${idx}</span>
                <input type="text" name="reg_type_opt_labels[]" class="form-control" value="" placeholder="Option Label" required>
                <input type="hidden" name="reg_type_opt_values[]" value="">
                <select name="reg_type_opt_flows[]" class="form-control">
                    <option value="none" selected>Standard Selection</option>
                    <option value="presentation">Show Presentation & Abstract Flow</option>
                    <option value="prizes">Show Distinguished Prizes Flow</option>
                </select>
                <button type="button" onclick="this.closest('.reg-type-crud-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 36px; height: 36px; border-radius: 8px; cursor: pointer;" title="Delete option box">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            `;
            wrapper.appendChild(row);
            row.querySelector('input[type="text"]').focus();
        }

        function addUploadBoxRow() {
            const wrapper = document.getElementById('reg-upload-boxes-wrapper');
            const idx = wrapper.querySelectorAll('.upload-box-crud-row').length + 1;
            const uniqKey = 'custom_upload_' + Date.now();
            const row = document.createElement('div');
            row.className = 'upload-box-crud-row';
            row.style.cssText = 'background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 14px 16px;';
            row.innerHTML = `
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.78rem; padding: 4px 11px; border-radius: 999px;">
                        <i class="fa-solid fa-file-arrow-up"></i> Upload Box #${idx} (New)
                    </span>
                    <button type="button" onclick="this.closest('.upload-box-crud-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 5px 11px; border-radius: 6px; font-weight: 700; font-size: 0.78rem; cursor: pointer;">
                        <i class="fa-solid fa-trash-can"></i> Delete Box
                    </button>
                </div>
                <input type="hidden" name="reg_upload_keys[]" value="${uniqKey}">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 10px;">
                    <div>
                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Box Title *</label>
                        <input type="text" name="reg_upload_titles[]" class="form-control" value="" placeholder="e.g. Bonafide Certificate" required>
                    </div>
                    <div>
                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Subtitle Note</label>
                        <input type="text" name="reg_upload_subs[]" class="form-control" value="" placeholder="Optional helper note">
                    </div>
                    <div>
                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Dropzone Prompt</label>
                        <input type="text" name="reg_upload_prompts[]" class="form-control" value="Click to Upload Document">
                    </div>
                    <div>
                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Format Hint</label>
                        <input type="text" name="reg_upload_hints[]" class="form-control" value="Supported formats: JPG, PNG, PDF (Max size: 5MB)">
                    </div>
                    <div>
                        <label style="font-size: 0.76rem; color: #475569; font-weight: 700; display: block; margin-bottom: 4px;">Required</label>
                        <select name="reg_upload_reqs[]" class="form-control">
                            <option value="0" selected>Optional</option>
                            <option value="1">Required</option>
                        </select>
                    </div>
                </div>
            `;
            wrapper.appendChild(row);
            row.querySelector('input[type="text"]').focus();
        }

        function addRegNoteRow() {
            const wrapper = document.getElementById('reg-notes-wrapper');
            const idx = wrapper.querySelectorAll('.reg-note-row').length + 1;
            const row = document.createElement('div');
            row.className = 'reg-note-row';
            row.style.cssText = 'display: flex; align-items: center; gap: 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 12px;';
            row.innerHTML = `
                <span style="background: #00A896; color: #fff; font-weight: 800; font-size: 0.75rem; padding: 3px 9px; border-radius: 999px;">#${idx}</span>
                <input type="text" name="reg_notes_list[]" class="form-control" value="" style="flex: 1;" placeholder="Enter note..." required>
                <button type="button" onclick="this.closest('.reg-note-row').remove()" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; width: 34px; height: 34px; border-radius: 8px; cursor: pointer; flex-shrink: 0;" title="Delete note">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            `;
            wrapper.appendChild(row);
            row.querySelector('input').focus();
        }

        function toggleOptionsGroup(prefix, typeVal) {
            const grp = document.getElementById(prefix + '_options_group');
            if (grp) grp.style.display = (typeVal === 'select') ? 'block' : 'none';
        }

        function openEditFieldModal(rf) {
            document.getElementById('editFieldForm').action = '/admin/registration-fields/' + rf.id;
            document.getElementById('edit_rf_label').value = rf.label || '';
            document.getElementById('edit_rf_type').value = rf.type || 'text';
            document.getElementById('edit_rf_placeholder').value = rf.placeholder || '';
            document.getElementById('edit_rf_grid_column').value = rf.grid_column || 'span 6';
            document.getElementById('edit_rf_sort_order').value = rf.sort_order || 0;
            document.getElementById('edit_rf_required').checked = !!rf.is_required;
            document.getElementById('edit_rf_options').value = Array.isArray(rf.options) ? rf.options.join(', ') : '';
            toggleOptionsGroup('edit_rf', rf.type || 'text');
            openModal('editFieldModal');
        }
    </script>

    <!-- Add Form Field Modal -->
    <div class="modal-overlay" id="addFieldModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 1.2rem;">Add Registration Form Field</h3>
                <button type="button" onclick="closeModal('addFieldModal')" style="background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" action="{{ route('admin.reg_fields.store') }}">
                @csrf
                <div class="modal-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Field Label *</label>
                            <input type="text" name="label" class="form-control" required placeholder="e.g. Designation">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Input Type</label>
                            <select name="type" class="form-control" onchange="toggleOptionsGroup('add_rf', this.value)">
                                <option value="text">Text</option>
                                <option value="email">Email</option>
                                <option value="tel">Phone / Tel</option>
                                <option value="number">Number</option>
                                <option value="select">Dropdown Select</option>
                                <option value="textarea">Multi-line Textarea</option>
                                <option value="date">Date</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Placeholder Text</label>
                        <input type="text" name="placeholder" class="form-control" placeholder="e.g. Enter your designation">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Grid Width</label>
                            <select name="grid_column" class="form-control">
                                <option value="span 3">Quarter Width (span 3)</option>
                                <option value="span 4">One Third (span 4)</option>
                                <option value="span 6" selected>Half Width (span 6)</option>
                                <option value="span 9">Three Quarters (span 9)</option>
                                <option value="span 12">Full Width (span 12)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ count($registrationFields) + 1 }}">
                        </div>
                    </div>
                    <div class="form-group" id="add_rf_options_group" style="display: none;">
                        <label class="form-label">Dropdown Options (Comma or new-line separated)</label>
                        <textarea name="options_text" rows="3" class="form-control" placeholder="Mr., Ms., Dr., Prof."></textarea>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="is_required" id="add_rf_req" value="1" checked>
                        <label for="add_rf_req" style="color: var(--admin-text); font-size: 0.92rem;">Required field</label>
                    </div>
                </div>
                <div style="padding: 18px 26px; border-top: 1px solid var(--admin-border); text-align: right; background: #f8fafc;">
                    <button type="button" class="btn" style="background: #e2e8f0; color: #475569; margin-right: 10px;" onclick="closeModal('addFieldModal')">Cancel</button>
                    <button type="submit" class="btn">Add Field</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Form Field Modal -->
    <div class="modal-overlay" id="editFieldModal">
        <div class="modal-container">
            <div class="modal-header">
                <h3 style="margin: 0; font-size: 1.2rem;">Edit Registration Form Field</h3>
                <button type="button" onclick="closeModal('editFieldModal')" style="background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="POST" id="editFieldForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Field Label *</label>
                            <input type="text" name="label" id="edit_rf_label" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Input Type</label>
                            <select name="type" id="edit_rf_type" class="form-control" onchange="toggleOptionsGroup('edit_rf', this.value)">
                                <option value="text">Text</option>
                                <option value="email">Email</option>
                                <option value="tel">Phone / Tel</option>
                                <option value="number">Number</option>
                                <option value="select">Dropdown Select</option>
                                <option value="textarea">Multi-line Textarea</option>
                                <option value="date">Date</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Placeholder Text</label>
                        <input type="text" name="placeholder" id="edit_rf_placeholder" class="form-control">
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                        <div class="form-group">
                            <label class="form-label">Grid Width</label>
                            <select name="grid_column" id="edit_rf_grid_column" class="form-control">
                                <option value="span 3">Quarter Width (span 3)</option>
                                <option value="span 4">One Third (span 4)</option>
                                <option value="span 6">Half Width (span 6)</option>
                                <option value="span 9">Three Quarters (span 9)</option>
                                <option value="span 12">Full Width (span 12)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" id="edit_rf_sort_order" class="form-control">
                        </div>
                    </div>
                    <div class="form-group" id="edit_rf_options_group" style="display: none;">
                        <label class="form-label">Dropdown Options (Comma or new-line separated)</label>
                        <textarea name="options_text" id="edit_rf_options" rows="3" class="form-control"></textarea>
                    </div>
                    <div class="checkbox-group">
                        <input type="checkbox" name="is_required" id="edit_rf_required" value="1">
                        <label for="edit_rf_required" style="color: var(--admin-text); font-size: 0.92rem;">Required field</label>
                    </div>
                </div>
                <div style="padding: 18px 26px; border-top: 1px solid var(--admin-border); text-align: right; background: #f8fafc;">
                    <button type="button" class="btn" style="background: #e2e8f0; color: #475569; margin-right: 10px;" onclick="closeModal('editFieldModal')">Cancel</button>
                    <button type="submit" class="btn">Update Field</button>
                </div>
            </form>
        </div>
    </div>
@endsection
