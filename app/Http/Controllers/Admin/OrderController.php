<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SendOrderEmailRequest;
use App\Models\Order;
use App\Notifications\SendEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use PDF;

class OrderController extends Controller
{
    public function index()
    {
        $order = Order::latest('id')->paginate(15);
        return view('admin.order', compact('order'));
    }

    public function delivered($id)
    {
        $order = Order::findOrFail($id);

        if ($order->delivery_status === Order::STATUS_CANCELLED) {
            return redirect()->back()->with('error', 'Không thể đánh dấu đã giao đối với đơn hàng đã bị hủy.');
        }

        $order->update([
            'delivery_status' => Order::STATUS_DELIVERED,
            'payment_status' => Order::PAYMENT_PAID,
        ]);

        return redirect()->back()->with('message', 'Đã cập nhật trạng thái giao hàng.');
    }

    public function printPdf($id)
    {
        $order = Order::findOrFail($id);
        $pdf = PDF::loadView('admin.pdf', compact('order'));

        return $pdf->download('order_details.pdf');
    }

    public function sendEmail($id)
    {
        $order = Order::findOrFail($id);
        return view('admin.email_info', compact('order'));
    }

    public function sendUserEmail(SendOrderEmailRequest $request, $id)
    {
        $order = Order::findOrFail($id);

        $details = $request->validated();

        Notification::send($order, new SendEmailNotification($details));

        return redirect()->back()->with('message', 'Đã gửi email thông báo đơn hàng thành công.');
    }

    public function search(Request $request)
    {
        $searchText = trim((string) $request->search);
        $order = Order::when($searchText !== '', function ($q) use ($searchText) {
                $q->where('name', 'LIKE', "%{$searchText}%")
                  ->orWhere('phone', 'LIKE', "%{$searchText}%")
                  ->orWhere('product_title', 'LIKE', "%{$searchText}%");
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.order', compact('order'));
    }
}
