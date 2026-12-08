@extends('layouts.admin_cms')

@section('header_title', 'Admin Account, Password & Portal Security')

@section('content')
<style>
    .account-wrap {
        display: flex;
        flex-direction: column;
        gap: 28px;
    }
    .sec-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        padding: 28px 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    }
    .sec-title {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 18px 0;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }
    .form-label {
        display: block;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 7px;
        font-size: 0.9rem;
    }
    .form-input {
        width: 100%;
        padding: 11px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.95rem;
        color: #0f172a;
        font-family: inherit;
        box-sizing: border-box;
    }
    .form-input:focus {
        border-color: #00A896;
        outline: none;
    }
    .grid-2 {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 18px;
    }
    .btn-teal {
        background: linear-gradient(135deg, #00A896, #028090);
        color: #ffffff;
        border: none;
        padding: 11px 24px;
        border-radius: 9px;
        font-weight: 700;
        font-size: 0.94rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(0, 168, 150, 0.25);
    }
    .admin-user-row {
        display: grid;
        grid-template-columns: 1fr 1.2fr 1fr auto;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .pw-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }
    .pw-input-wrap .form-input {
        padding-right: 42px;
    }
    .pw-toggle-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 4px 6px;
        font-size: 0.98rem;
        line-height: 1;
        transition: color 0.2s ease;
    }
    .pw-toggle-btn:hover {
        color: #00A896;
    }
    @media (max-width: 900px) {
        .admin-user-row {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $loginLogo = !empty($settings['login_logo']) ? $settings['login_logo'] : ($settings['nav_logo_main'] ?? 'images/MMC-LOGO-2.jpg');
    $loginPageTitle = $settings['login_page_title'] ?? 'Admin Login - Global One Health Confluence 2026';
    $loginHeading = $settings['login_heading'] ?? 'Admin Portal';
    $loginSubtitle = $settings['login_subtitle'] ?? 'Secure access for Global One Health Confluence 2026';
    $loginEmailLabel = $settings['login_email_label'] ?? 'Email Address';
    $loginPasswordLabel = $settings['login_password_label'] ?? 'Password';
    $loginBtnText = $settings['login_btn_text'] ?? 'Login';
    $loginBackText = $settings['login_back_text'] ?? 'Back to Main Website';
@endphp

<div class="account-wrap">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px;">
        <div>
            <h2 style="font-size: 1.7rem; font-weight: 800; color: #0a192f; margin: 0 0 4px 0;">
                <i class="fa-solid fa-shield-halved" style="color: #00A896; margin-right: 8px;"></i> Admin Account, Password &amp; Portal Security
            </h2>
            <p style="color: #64748b; font-size: 0.95rem; margin: 0;">Change your admin login email/password, manage admin accounts, and customize the Admin Login Portal.</p>
        </div>
        <a href="{{ route('login') }}" target="_blank" style="background: #ffffff; color: #0f172a; border: 1.5px solid #cbd5e1; padding: 10px 18px; border-radius: 10px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview Login Page
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; border-radius: 12px; padding: 15px 20px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
            <i class="fa-solid fa-circle-check" style="font-size: 1.25rem;"></i> {{ session('success') }}
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; border-radius: 12px; padding: 15px 20px; font-weight: 600;">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- 1. Change My Admin Profile & Password -->
    <div class="sec-card">
        <div class="sec-title">
            <span><i class="fa-solid fa-key" style="color: #00A896; margin-right: 8px;"></i> 1. Change My Admin Credentials &amp; Password</span>
        </div>

        <form method="POST" action="{{ route('admin.account.profile.update') }}">
            @csrf
            <div class="grid-2" style="margin-bottom: 18px;">
                <div>
                    <label class="form-label">Admin Display Name</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name', $user->name ?? 'Admin User') }}" required>
                </div>
                <div>
                    <label class="form-label">Admin Login Email</label>
                    <input type="email" name="email" class="form-input" value="{{ old('email', $user->email ?? '') }}" required>
                </div>
            </div>

            <div class="grid-2" style="margin-bottom: 20px;">
                <div>
                    <label class="form-label">Current Password <span style="color: #64748b; font-weight: 500;">(required only if changing password)</span></label>
                    <div class="pw-input-wrap">
                        <input type="password" name="current_password" class="form-input" placeholder="Enter current password">
                        <button type="button" class="pw-toggle-btn" onclick="toggleAdminPassword(this)" aria-label="Toggle password visibility"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <div>
                    <label class="form-label">New Password <span style="color: #64748b; font-weight: 500;">(min 6 characters)</span></label>
                    <div class="pw-input-wrap">
                        <input type="password" name="new_password" class="form-input" placeholder="Leave blank to keep existing password">
                        <button type="button" class="pw-toggle-btn" onclick="toggleAdminPassword(this)" aria-label="Toggle password visibility"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <div>
                    <label class="form-label">Confirm New Password</label>
                    <div class="pw-input-wrap">
                        <input type="password" name="new_password_confirmation" class="form-input" placeholder="Re-enter new password">
                        <button type="button" class="pw-toggle-btn" onclick="toggleAdminPassword(this)" aria-label="Toggle password visibility"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
            </div>

            <div style="text-align: right;">
                <button type="submit" class="btn-teal">
                    <i class="fa-solid fa-floppy-disk"></i> Update My Account &amp; Password
                </button>
            </div>
        </form>
    </div>

    <!-- 2. Admin Users Directory (Full CRUD) -->
    <div class="sec-card">
        <div class="sec-title">
            <span><i class="fa-solid fa-users-gear" style="color: #00A896; margin-right: 8px;"></i> 2. Admin Accounts Directory (CRUD)</span>
            <span style="font-size: 0.82rem; font-weight: 700; color: #0d9488; background: #e6fffa; padding: 4px 12px; border-radius: 20px;">{{ $admins->count() }} Admin User(s)</span>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 24px;">
            @foreach($admins as $adm)
                <div class="admin-user-row">
                    <form method="POST" action="{{ route('admin.account.admins.update', $adm->id) }}" style="display: contents;">
                        @csrf @method('PUT')
                        <div>
                            <label class="form-label" style="font-size: 0.78rem; margin-bottom: 4px;">Name @if(auth()->id() === $adm->id)<span style="color:#00A896;">(You)</span>@endif</label>
                            <input type="text" name="name" class="form-input" value="{{ $adm->name }}" required>
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 0.78rem; margin-bottom: 4px;">Email</label>
                            <input type="email" name="email" class="form-input" value="{{ $adm->email }}" required>
                        </div>
                        <div>
                            <label class="form-label" style="font-size: 0.78rem; margin-bottom: 4px;">Reset Password (Optional)</label>
                            <div class="pw-input-wrap">
                                <input type="password" name="password" class="form-input" placeholder="Leave blank to keep">
                                <button type="button" class="pw-toggle-btn" onclick="toggleAdminPassword(this)" aria-label="Toggle password visibility"><i class="fa-solid fa-eye"></i></button>
                            </div>
                        </div>
                        <div style="display: flex; gap: 8px; align-items: end; padding-top: 20px;">
                            <button type="submit" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; padding: 10px 14px; border-radius: 8px; font-weight: 700; font-size: 0.84rem; cursor: pointer;">
                                <i class="fa-solid fa-check"></i> Save
                            </button>
                    </form>
                            @if(auth()->id() !== $adm->id && $admins->count() > 1)
                                <form method="POST" action="{{ route('admin.account.admins.destroy', $adm->id) }}" onsubmit="return confirm('Delete admin {{ addslashes($adm->name) }}?');" style="margin: 0;">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background: #fee2e2; color: #dc2626; border: 1px solid #fecaca; padding: 10px 12px; border-radius: 8px; cursor: pointer;" title="Delete Admin">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                </div>
            @endforeach
        </div>

        <!-- Add New Admin Form -->
        <form method="POST" action="{{ route('admin.account.admins.store') }}" style="background: #f0fdf4; border: 1.5px dashed #86efac; border-radius: 12px; padding: 20px;">
            @csrf
            <h4 style="margin: 0 0 14px 0; font-size: 1rem; font-weight: 800; color: #166534;">
                <i class="fa-solid fa-user-plus"></i> Add New Admin Account
            </h4>
            <div class="grid-2" style="margin-bottom: 14px;">
                <div>
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-input" placeholder="e.g. Conference Coordinator" required>
                </div>
                <div>
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-input" placeholder="admin2@example.com" required>
                </div>
                <div>
                    <label class="form-label">Password (min 6 chars)</label>
                    <div class="pw-input-wrap">
                        <input type="password" name="password" class="form-input" required>
                        <button type="button" class="pw-toggle-btn" onclick="toggleAdminPassword(this)" aria-label="Toggle password visibility"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
                <div>
                    <label class="form-label">Confirm Password</label>
                    <div class="pw-input-wrap">
                        <input type="password" name="password_confirmation" class="form-input" required>
                        <button type="button" class="pw-toggle-btn" onclick="toggleAdminPassword(this)" aria-label="Toggle password visibility"><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>
            </div>
            <div style="text-align: right;">
                <button type="submit" class="btn-teal">
                    <i class="fa-solid fa-plus"></i> Create Admin User
                </button>
            </div>
        </form>
    </div>

    <!-- 3. Dynamic Admin Login Portal Branding -->
    <div class="sec-card">
        <div class="sec-title">
            <span><i class="fa-solid fa-right-to-bracket" style="color: #00A896; margin-right: 8px;"></i> 3. Admin Login Portal Branding (Dynamic Preview &amp; Settings)</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 28px; align-items: start;">
            <!-- Live Mini Preview -->
            <div style="background: #F7F9FC; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 26px;">
                <div style="background: #ffffff; border-radius: 14px; padding: 28px 24px; border: 1px solid #e2e8f0; box-shadow: 0 8px 20px rgba(17,35,64,0.06); text-align: center;">
                    <img src="{{ asset($loginLogo) }}" alt="Login Logo" style="max-height: 75px; margin-bottom: 12px; mix-blend-mode: multiply;">
                    <h3 style="margin: 0; font-size: 1.4rem; color: #112340; font-weight: 800;">{{ $loginHeading }}</h3>
                    <p style="margin: 6px 0 18px 0; color: #64748b; font-size: 0.9rem;">{{ $loginSubtitle }}</p>
                    <div style="text-align: left; font-size: 0.82rem; font-weight: 700; color: #112340; margin-bottom: 4px;">{{ $loginEmailLabel }}</div>
                    <div style="background: #eef2ff; padding: 9px 12px; border-radius: 8px; margin-bottom: 12px; color: #334155; font-size: 0.85rem; text-align: left;">{{ $user->email ?? 'admin@example.com' }}</div>
                    <div style="text-align: left; font-size: 0.82rem; font-weight: 700; color: #112340; margin-bottom: 4px;">{{ $loginPasswordLabel }}</div>
                    <div style="background: #eef2ff; padding: 9px 12px; border-radius: 8px; margin-bottom: 16px; color: #334155; font-size: 0.85rem; text-align: left;">••••••••</div>
                    <div style="background: #112340; color: #ffffff; padding: 10px; border-radius: 8px; font-weight: 700; font-size: 0.92rem;">{{ $loginBtnText }}</div>
                    <div style="margin-top: 14px; font-size: 0.82rem; color: #64748b;"><i class="fa-solid fa-arrow-left"></i> {{ $loginBackText }}</div>
                </div>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('admin.account.portal.update') }}" enctype="multipart/form-data">
                @csrf
                <div style="display: flex; flex-direction: column; gap: 14px;">
                    <div>
                        <label class="form-label">Portal Logo Image</label>
                        <input type="file" name="login_logo" class="form-input" accept="image/*">
                        @if(!empty($settings['login_logo']))
                            <label style="display: inline-flex; align-items: center; gap: 6px; color: #dc2626; font-size: 0.82rem; font-weight: 600; margin-top: 6px; cursor: pointer;">
                                <input type="checkbox" name="remove_login_logo" value="1"> Reset to Main Header Logo
                            </label>
                        @endif
                    </div>
                    <div>
                        <label class="form-label">Browser Tab Title</label>
                        <input type="text" name="login_page_title" class="form-input" value="{{ $loginPageTitle }}" required>
                    </div>
                    <div>
                        <label class="form-label">Portal Heading</label>
                        <input type="text" name="login_heading" class="form-input" value="{{ $loginHeading }}" required>
                    </div>
                    <div>
                        <label class="form-label">Portal Subtitle</label>
                        <input type="text" name="login_subtitle" class="form-input" value="{{ $loginSubtitle }}" required>
                    </div>
                    <div class="grid-2">
                        <div>
                            <label class="form-label">Email Field Label</label>
                            <input type="text" name="login_email_label" class="form-input" value="{{ $loginEmailLabel }}" required>
                        </div>
                        <div>
                            <label class="form-label">Password Field Label</label>
                            <input type="text" name="login_password_label" class="form-input" value="{{ $loginPasswordLabel }}" required>
                        </div>
                    </div>
                    <div class="grid-2">
                        <div>
                            <label class="form-label">Login Button Text</label>
                            <input type="text" name="login_btn_text" class="form-input" value="{{ $loginBtnText }}" required>
                        </div>
                        <div>
                            <label class="form-label">Back Link Text</label>
                            <input type="text" name="login_back_text" class="form-input" value="{{ $loginBackText }}" required>
                        </div>
                    </div>
                    <div style="text-align: right; margin-top: 6px;">
                        <button type="submit" class="btn-teal">
                            <i class="fa-solid fa-floppy-disk"></i> Save Login Portal Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleAdminPassword(btn) {
    const wrap = btn.closest('.pw-input-wrap');
    if (!wrap) return;
    const input = wrap.querySelector('input');
    const icon = btn.querySelector('i');
    if (!input || !icon) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.classList.toggle('fa-eye', !show);
    icon.classList.toggle('fa-eye-slash', show);
}
</script>
@endsection
