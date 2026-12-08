@extends('layouts.admin_cms')

@section('header_title', 'Manage Registration Fees')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="color: var(--admin-sidebar); font-size: 1.5rem;">Pricing Plans</h2>
        <button class="btn" onclick="openModal('addModal')" style="display: flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-plus"></i> Add New Plan
        </button>
    </div>

    @if(session('success'))
        <div style="background: rgba(164, 198, 57, 0.15); border-left: 4px solid var(--admin-green); padding: 15px; margin-bottom: 25px; border-radius: 4px; color: #627722;">
            <i class="fa-solid fa-circle-check" style="margin-right: 5px;"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card">
        @if(count($fees) > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: separate; border-spacing: 0; text-align: left; white-space: nowrap;">
                    <thead>
                        <tr style="background-color: #f8fafc;">
                            <th style="padding: 16px 20px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; border-top-left-radius: 8px;">Sort Order</th>
                            <th style="padding: 16px 20px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Category Name</th>
                            <th style="padding: 16px 20px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Price (INR)</th>
                            <th style="padding: 16px 20px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Features</th>
                            <th style="padding: 16px 20px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                            <th style="padding: 16px 20px; border-bottom: 2px solid var(--admin-border); color: #475569; font-weight: 700; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; border-top-right-radius: 8px; text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fees as $fee)
                            <tr style="border-bottom: 1px solid var(--admin-border); transition: background-color 0.2s;" onmouseover="this.style.backgroundColor='#f1f5f9';" onmouseout="this.style.backgroundColor='transparent';">
                                <td style="padding: 18px 20px; color: #64748b; font-weight: 500; border-bottom: 1px solid var(--admin-border);">{{ $fee->sort_order }}</td>
                                <td style="padding: 18px 20px; font-weight: 600; color: #0f172a; font-size: 1rem; border-bottom: 1px solid var(--admin-border);">
                                    {{ $fee->category_name }}
                                    @if($fee->is_highlighted)
                                        <span style="margin-left: 10px; background: #fffbeb; color: #d97706; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; text-transform: uppercase; border: 1px solid #fde68a; font-weight: 700; display: inline-block;"><i class="fa-solid fa-star" style="margin-right: 4px;"></i> Highlighted</span>
                                    @endif
                                </td>
                                <td style="padding: 18px 20px; color: var(--admin-primary); font-weight: 700; font-size: 1.1rem; border-bottom: 1px solid var(--admin-border);">₹{{ number_format($fee->price_inr) }}</td>
                                <td style="padding: 18px 20px; font-size: 0.9rem; color: #64748b; border-bottom: 1px solid var(--admin-border);">
                                    @php $features = json_decode($fee->features, true) ?? []; @endphp
                                    <span style="background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 6px; font-weight: 600; font-size: 0.8rem; display: inline-block; white-space: nowrap;">{{ count($features) }} features listed</span>
                                </td>
                                <td style="padding: 18px 20px; border-bottom: 1px solid var(--admin-border);">
                                    @if($fee->is_active)
                                        <span style="background: #ecfccb; color: #4d7c0f; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; border: 1px solid #d9f99d; display: inline-block;">Active</span>
                                    @else
                                        <span style="background: #fee2e2; color: #b91c1c; padding: 6px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; border: 1px solid #fecaca; display: inline-block;">Disabled</span>
                                    @endif
                                </td>
                                <td style="padding: 18px 20px; border-bottom: 1px solid var(--admin-border); text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <button class="btn" style="background: #e2e8f0; color: #334155; padding: 8px 16px; border-radius: 6px;" onclick='openEditModal(@json($fee))'>
                                            <i class="fa-solid fa-pen-to-square" style="margin-right: 4px;"></i> Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.fees.delete', $fee->id) }}" onsubmit="return confirm('Are you sure you want to delete this plan?');" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn" style="background: #fee2e2; color: #ef4444; padding: 8px 12px; border-radius: 6px;">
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
            <p style="text-align: center; color: #94a3b8; padding: 30px;">No fee plans created yet.</p>
        @endif
    </div>
    

    <!-- Registration Page Content & Payment Settings (Synced 1:1 with /registration) -->
    @php
        $regPageSettings = \App\Models\SiteSetting::pluck('value', 'key')->toArray();
        $defaultNotesText = "Registration fee is non-refundable.\nThe fee is per delegate and includes GST.\nEach delegate is entitled to attend all conference sessions.\nAccommodation and travel expenses are not included in the registration fee.";
    @endphp
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 40px; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div>
            <h2 style="color: var(--admin-sidebar); font-size: 1.5rem; margin: 0 0 4px 0;">Registration Page Content &amp; Payment Settings</h2>
            <p style="color: #64748b; font-size: 0.9rem; margin: 0;">Customize the Registration page banner, Scan to Pay QR &amp; PayU link, Payment Verification labels, and Please Note bullets.</p>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('admin.settings.registration') }}" class="btn" style="background: #f1f5f9; color: #0f172a; border: 1px solid #cbd5e1;">
                <i class="fa-solid fa-list-check" style="margin-right: 5px;"></i> Edit Registration Process Box
            </a>
            <a href="{{ route('registration') }}" target="_blank" class="btn" style="background: #00A896;">
                <i class="fa-solid fa-arrow-up-right-from-square" style="margin-right: 5px;"></i> View Live Page
            </a>
        </div>
    </div>

    <div class="card" style="padding: 28px;">
        <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 20px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Page Banner Title</label>
                    <input type="text" name="banner_registration_title" class="form-control" value="{{ $regPageSettings['banner_registration_title'] ?? 'REGISTRATION' }}">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Select Category Heading</label>
                    <input type="text" name="reg_category_title" class="form-control" value="{{ $regPageSettings['reg_category_title'] ?? 'Select Category' }}">
                </div>
                <div class="form-group" style="margin-bottom: 0; grid-column: 1 / -1;">
                    <label class="form-label">Select Category Subtitle</label>
                    <input type="text" name="reg_category_subtitle" class="form-control" value="{{ $regPageSettings['reg_category_subtitle'] ?? 'Registration includes conference kit, certificate, lunch and refreshment.' }}">
                </div>
            </div>

            <div style="border-top: 1px dashed #cbd5e1; padding-top: 20px; margin-bottom: 20px;">
                <h4 style="margin: 0 0 14px 0; color: #0f172a; font-weight: 700;"><i class="fa-solid fa-qrcode" style="color: #00A896; margin-right: 6px;"></i> Scan to Pay Section</h4>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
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
            </div>

            <div style="border-top: 1px dashed #cbd5e1; padding-top: 20px; margin-bottom: 20px;">
                <h4 style="margin: 0 0 14px 0; color: #0f172a; font-weight: 700;"><i class="fa-solid fa-file-invoice-dollar" style="color: #00A896; margin-right: 6px;"></i> Payment Verification, Consent &amp; Submit</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 14px;">
                    <div>
                        <label class="form-label">Payment Verification Title</label>
                        <input type="text" name="reg_pay_verify_title" class="form-control" value="{{ $regPageSettings['reg_pay_verify_title'] ?? 'Payment Verification' }}">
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
            </div>

            <div style="border-top: 1px dashed #cbd5e1; padding-top: 20px; margin-bottom: 20px;">
                <h4 style="margin: 0 0 14px 0; color: #0f172a; font-weight: 700;"><i class="fa-solid fa-circle-info" style="color: #00A896; margin-right: 6px;"></i> Please Note Box</h4>
                <div class="form-group">
                    <label class="form-label">Notes Heading</label>
                    <input type="text" name="reg_notes_title" class="form-control" value="{{ $regPageSettings['reg_notes_title'] ?? 'Please Note :' }}">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label">Notes Bullet Points (One per line)</label>
                    <textarea name="reg_notes_items" rows="4" class="form-control">{{ $regPageSettings['reg_notes_items'] ?? $defaultNotesText }}</textarea>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn" style="padding: 12px 28px; font-size: 0.98rem;">
                    <i class="fa-solid fa-floppy-disk" style="margin-right: 6px;"></i> Save Registration Page Settings
                </button>
            </div>
        </form>
    </div>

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
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">Price (INR)</label>
                            <input type="text" name="price_inr" class="form-control" required placeholder="e.g. 5,000">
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
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label class="form-label">Price (INR)</label>
                            <input type="text" name="price_inr" id="edit_price" class="form-control" required>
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
            document.getElementById('edit_sort').value = fee.sort_order;
            
            let features = JSON.parse(fee.features);
            document.getElementById('edit_features').value = features ? features.join('\n') : '';
            
            document.getElementById('edit_active').checked = fee.is_active ? true : false;
            document.getElementById('edit_highlight').checked = fee.is_highlighted ? true : false;
            
            openModal('editModal');
        }
    </script>
@endsection
