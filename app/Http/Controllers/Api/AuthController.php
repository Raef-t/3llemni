<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    protected AuthService $authService;
    public function __construct(AuthService $authService)
    {

        $this->authService = $authService;
    }
    public function register(RegisterRequest $request)
    {
        // تحقق من وجود البريد الإلكتروني مسبقًا (إذا تم إرساله)
        if ($request->filled('email')) {
            $emailExists = User::where('email', $request->email)->exists();
            if ($emailExists) {
                return response()->json([
                    'status' => false,
                    'message' => 'البريد الإلكتروني مستخدم مسبقاً.'
                ], 422);
            }
        }

        // تحقق من وجود رقم الهاتف مسبقًا (إذا تم إرساله)
        if ($request->filled('phone')) {
            $phoneExists = User::where('phone', $request->phone)->exists();
            if ($phoneExists) {
                return response()->json([
                    'status' => false,
                    'message' => 'رقم الهاتف مستخدم مسبقاً.'
                ], 422);
            }
        }

        // نحاكي توليد كود تحقق مؤقت
        $verificationCode = rand(100000, 999999);

        // إنشاء المستخدم
        $user = User::create([
            'name' => $request->name,
            'surname' => $request->surname,
            'phone' => $request->phone,
            'email' => $request->filled('email') ? $request->email : null,
            'birth_date' => $request->birth_date, // حقل المواليد بدلاً من العمر
            'password' => Hash::make($request->password),
            'verification_code' => $verificationCode,
            'type' => $request->type, // email أو phone
            'platform_type' => $request->platform_type ?? 'mobile',
            'referral_code' => $request->referral_code ?? null,
            'fcm_id' => $request->fcm_id ?? null,
            'registration' => 0,
        ]);

        // نعيد البيانات بدون إرسال فعلي للكود
        return response()->json([
            'status' => true,
            'message' => 'تم إنشاء الحساب بنجاح، بانتظار التحقق',
            'data' => [
                'user_id' => $user->id,
                'verification_code' => $verificationCode // للاختبار فقط
            ]
        ]);
    }


    public function verifyCode(Request $request)
    {
        $validatedData = $request->validate([
            'phone' => 'required|exists:users,phone',
            'code' => 'required|numeric',
        ], [
            'phone.required' => 'رقم الهاتف مطلوب.',
            'phone.exists' => 'المستخدم غير موجود.',
            'code.required' => 'كود التحقق مطلوب.',
            'code.numeric' => 'كود التحقق يجب أن يكون رقماً.',
        ]);

        $user = User::where('phone', $validatedData['phone'])->first();

        if ($user->verification_code == $validatedData['code']) {
            $user->verified_at = now();
            $user->verification_code = null;
            $user->registration = 1;
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'تم التحقق بنجاح'
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'كود التحقق غير صحيح'
        ], 422);
    }


    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = $request->identifier;
        $password = $request->password;

        // البحث عن المستخدم حسب البريد أو الهاتف
        $user = User::where('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'المستخدم غير موجود',
                'account_status' => 'not_found'
            ], 404);
        }

        // تحقق من كلمة المرور
        if (!Hash::check($password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'كلمة المرور غير صحيحة',
                'account_status' => 'wrong_password'
            ], 401);
        }

        // تحقق من حالة التسجيل (التحقق)
        if ($user->registration !== 1) {
            return response()->json([
                'status' => false,
                'message' => 'لم يتم التحقق من الحساب بعد',
                'account_status' => 'pending_verification'
            ], 403);
        }

        // تحديث وقت آخر تسجيل دخول
        $user->last_login_at = now();
        $user->save();

        // إنشاء التوكن
        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل الدخول بنجاح',
            'token' => $token,
            'user' => $user,
            'account_status' => 'active'
        ]);
    }



    public function forgot(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email|exists:users,email',
            'phone' => 'nullable|string|exists:users,phone',
        ], [
            'email.exists' => 'البريد الإلكتروني غير موجود.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'phone.exists' => 'رقم الهاتف غير موجود.',
            'phone.string' => 'صيغة رقم الهاتف غير صحيحة.',
        ]);

        if ($request->filled('email')) {
            $identifier = 'email';
            $value = $request->email;
        } elseif ($request->filled('phone')) {
            $identifier = 'phone';
            $value = $request->phone;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'يجب إدخال البريد الإلكتروني أو رقم الهاتف.'
            ], 422);
        }

        $token = rand(100000, 999999);

        // حذف الرموز القديمة لنفس المستخدم
        DB::table('password_resets')->where($identifier, $value)->delete();

        // إدخال الرمز الجديد
        DB::table('password_resets')->insert([
            $identifier => $value,
            'token' => $token,
            'created_at' => Carbon::now(),
        ]);

        // إرسال الرمز عبر البريد أو SMS (يمكن إضافته لاحقًا)
        // حالياً نعيد الرمز في الرد لاختبار الAPI

        return response()->json([
            'status' => true,
            'message' => 'تم إنشاء رمز التحقق',
            'token' => $token,
        ]);
    }



    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'token' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($request->filled('email')) {
            $identifier = 'email';
            $value = $request->email;
        } elseif ($request->filled('phone')) {
            $identifier = 'phone';
            $value = $request->phone;
        } else {
            return response()->json([
                'status' => false,
                'message' => 'يجب إدخال البريد الإلكتروني أو رقم الهاتف.'
            ], 422);
        }

        $reset = DB::table('password_resets')
            ->where($identifier, $value)
            ->where('token', $request->token)
            ->first();

        if (!$reset) {
            return response()->json([
                'status' => false,
                'message' => 'رمز التحقق غير صحيح أو منتهي الصلاحية.'
            ], 422);
        }

        // تحديث كلمة المرور في جدول المستخدمين
        $user = User::where($identifier, $value)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'المستخدم غير موجود.'
            ], 404);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // حذف السجل بعد إعادة التعيين
        DB::table('password_resets')->where($identifier, $value)->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم تحديث كلمة المرور بنجاح.'
        ]);
    }
    public function resendVerificationCode(Request $request)
    {
        $request->validate([
            'phone' => 'required|exists:users,phone',
        ], [
            'phone.exists' => 'رقم الهاتف غير موجود لدينا. يرجى التأكد من الرقم وإعادة المحاولة.',
            'phone.required' => 'حقل رقم الهاتف مطلوب.',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if ($user->registration == 1) {
            return response()->json([
                'status' => false,
                'message' => 'الحساب تم تفعيله مسبقاً.'
            ], 400);
        }

        // توليد كود تحقق جديد
        $verificationCode = rand(100000, 999999);
        $user->verification_code = $verificationCode;
        $user->save();

        // إرسال الكود للمستخدم (SMS أو Email)
        return response()->json([
            'status' => true,
            'message' => 'تم إعادة إرسال كود التحقق',
            'verification_code' => $verificationCode // للاختبار فقط
        ]);
    }
    public function logout(Request $request)
    {
        if (!$request->user()) {
            return response()->json([
                'status' => false,
                'message' => 'يجب تسجيل الدخول أولاً.'
            ], 401);
        }

        $request->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'تم تسجيل الخروج من جميع الأجهزة'
        ]);
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $user = $request->user();

        $success = $this->authService->changePassword(
            $user,
            $request->current_password,
            $request->new_password
        );

        if (!$success) {
            return response()->json(['message' => 'كلمة المرور الحالية غير صحيحة'], 403);
        }

        return response()->json(['message' => 'تم تغيير كلمة المرور']);
    }
}
