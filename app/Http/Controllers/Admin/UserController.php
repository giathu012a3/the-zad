<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $user = User::latest('id')->paginate(15);
        return view('admin.view_Admin', compact('user'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id === (int) Auth::id()) {
            return redirect()->back()->with('error', 'Không thể tự xóa tài khoản đang đăng nhập.');
        }

        if ($user->usertype == '1' && User::where('usertype', '1')->count() <= 1) {
            return redirect()->back()->with('error', 'Không thể xóa quản trị viên cuối cùng của hệ thống.');
        }

        $user->delete();

        return redirect()->back()->with('message', 'Xóa người dùng thành công');
    }

    public function changeRole($id)
    {
        $user = User::findOrFail($id);

        if ((int) $user->id === (int) Auth::id()) {
            return redirect()->back()->with('error', 'Không thể tự thay đổi quyền của chính mình.');
        }

        if ($user->usertype == '1' && User::where('usertype', '1')->count() <= 1) {
            return redirect()->back()->with('error', 'Phải có ít nhất một quản trị viên trong hệ thống.');
        }

        $user->usertype = ($user->usertype == 1) ? 0 : 1;
        $user->save();

        return redirect()->back()->with('message', 'Chuyển quyền thành công');
    }

    public function search(Request $request)
    {
        $searchText = trim((string) $request->search_admin);
        $user = User::when($searchText !== '', function ($q) use ($searchText) {
                $q->where('name', 'LIKE', "%{$searchText}%")
                  ->orWhere('email', 'LIKE', "%{$searchText}%")
                  ->orWhere('phone', 'LIKE', "%{$searchText}%");
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.view_Admin', compact('user'));
    }
}
