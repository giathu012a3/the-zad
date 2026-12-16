@extends('layouts.admin')

@section('title', 'Quản lý tài khoản — The Zad')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-[#0F172A]">Tài khoản &amp; Phân quyền</h1>
        <p class="mt-1 text-sm text-[#64748B]">Quản lý người dùng và quyền quản trị (chặn tự xóa hoặc tự hạ quyền).</p>
    </div>

    <form action="{{ route('admin.users.search') }}" method="GET" class="flex flex-wrap gap-2 max-w-xl">
        <label for="search_admin" class="sr-only">Tìm kiếm người dùng</label>
        <input id="search_admin" type="search" name="search_admin" value="{{ request('search_admin') }}"
               placeholder="Tìm theo tên, email hoặc số điện thoại..."
               class="flex-1 min-w-[220px] rounded-full border border-zad-adminBorder bg-white px-4 py-2 text-sm text-[#0F172A] focus:border-zad-adminTeal focus:ring-0">
        <button type="submit" class="rounded-full bg-[#0F172A] px-5 py-2 text-sm font-semibold text-white hover:bg-zad-adminTeal transition-colors">
            Tìm kiếm
        </button>
    </form>

    {{-- Mobile stacked user cards --}}
    <div class="md:hidden space-y-3">
        @forelse ($user as $account)
            @php $isSelf = (int) $account->id === (int) Auth::id(); @endphp
            <article class="rounded-2xl border border-zad-adminBorder bg-white p-4 shadow-[0_1px_8px_rgba(15,23,42,0.04)] space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#0F172A] truncate">
                            {{ $account->name }}
                            @if ($isSelf)
                                <span class="ml-1 rounded-full bg-zad-adminTealSoft px-2 py-0.5 text-[10px] font-semibold text-zad-adminTealDark">Bạn</span>
                            @endif
                        </p>
                        <p class="text-xs text-[#64748B] truncate">{{ $account->email }}</p>
                    </div>
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $account->usertype == 1 ? 'bg-zad-adminTealSoft text-zad-adminTealDark' : 'bg-slate-100 text-[#64748B]' }}">
                        {{ $account->usertype == 1 ? 'Admin' : 'Khách' }}
                    </span>
                </div>
                <p class="text-xs text-[#64748B]">{{ $account->phone ?: 'Chưa cập nhật SĐT' }} · {{ $account->address ?: 'Chưa cập nhật địa chỉ' }}</p>
                @if (!$isSelf)
                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-zad-adminBorder">
                        <form action="{{ route('admin.users.change_role', $account->id) }}" method="POST"
                              onsubmit="return confirm('Bạn có chắc muốn thay đổi quyền của người dùng này?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-full border border-zad-adminBorder px-3 py-1.5 text-xs font-semibold text-[#0F172A]">
                                {{ $account->usertype == 1 ? 'Đổi thành User' : 'Đổi thành Admin' }}
                            </button>
                        </form>
                        <form action="{{ route('admin.users.destroy', $account->id) }}" method="POST"
                              onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-red-200 bg-[#FEE2E2] px-3 py-1.5 text-xs font-semibold text-[#DC2626]">Xóa</button>
                        </form>
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-2xl border border-zad-adminBorder bg-white p-8 text-center text-sm text-[#64748B]">Không tìm thấy tài khoản nào.</div>
        @endforelse
    </div>

    <div tabindex="0" role="region" aria-label="Bảng tài khoản người dùng" class="hidden md:block overflow-x-auto rounded-2xl border border-zad-adminBorder bg-white shadow-[0_1px_2px_rgba(15,23,42,0.04),0_1px_12px_rgba(15,23,42,0.04)]">
        <table class="min-w-full divide-y divide-zad-adminBorder text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-[#64748B]">
                <tr>
                    <th scope="col" class="px-5 py-3.5">Người dùng</th>
                    <th scope="col" class="px-5 py-3.5">Liên hệ</th>
                    <th scope="col" class="px-5 py-3.5">Vai trò</th>
                    <th scope="col" class="px-5 py-3.5">Email</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zad-adminBorder">
                @forelse ($user as $account)
                    @php $isSelf = (int) $account->id === (int) Auth::id(); @endphp
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="font-semibold text-[#0F172A]">
                                {{ $account->name }}
                                @if ($isSelf)
                                    <span class="ml-1 rounded-full bg-zad-adminTealSoft px-2 py-0.5 text-[11px] font-semibold text-zad-adminTealDark">Bạn</span>
                                @endif
                            </p>
                            <p class="text-xs text-[#64748B]">{{ $account->email }}</p>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-[#64748B]">
                            <p>{{ $account->phone ?: 'Chưa cập nhật SĐT' }}</p>
                            <p>{{ $account->address ?: 'Chưa cập nhật địa chỉ' }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            @if ($account->usertype == 1)
                                <span class="inline-flex rounded-full bg-zad-adminTealSoft text-zad-adminTealDark px-2.5 py-0.5 text-xs font-semibold">Admin</span>
                            @else
                                <span class="inline-flex rounded-full bg-slate-100 text-[#64748B] px-2.5 py-0.5 text-xs font-medium">Khách hàng</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            @if ($account->email_verified_at !== null)
                                <span class="text-xs font-semibold text-[#16A34A]">Đã xác thực</span>
                            @else
                                <span class="text-xs font-semibold text-amber-700">Chưa xác thực</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if ($isSelf)
                                <span class="text-xs text-[#94A3B8]">Tài khoản đang đăng nhập</span>
                            @else
                                <div class="inline-flex items-center gap-2">
                                    <form action="{{ route('admin.users.change_role', $account->id) }}" method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn thay đổi quyền của người dùng này?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-full border border-zad-adminBorder px-3.5 py-1.5 text-xs font-semibold text-[#0F172A] hover:border-zad-adminTeal">
                                            {{ $account->usertype == 1 ? 'Chuyển thành User' : 'Chuyển thành Admin' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.destroy', $account->id) }}" method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-200 bg-[#FEE2E2] px-3.5 py-1.5 text-xs font-semibold text-[#DC2626] hover:bg-red-200/70">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-[#64748B]">Không tìm thấy tài khoản nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (method_exists($user, 'links'))
        <div>{{ $user->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
