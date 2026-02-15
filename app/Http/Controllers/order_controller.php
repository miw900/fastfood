<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Xendit\Configuration;
use Xendit\Xendit;
use Xendit\Invoice\CreateInvoiceRequest;
use Xendit\Invoice\CreateInvoiceResponse;
use Xendit\Invoice\CreateInvoiceRequestItem;

use Xendit\Invoice\InvoiceApi;
use Barryvdh\DomPDF\Facade\Pdf;
use Xendit\Invoice\InvoiceCallback;


use App\Models\Payment;

use Illuminate\Http\Request;

class order_controller extends Controller
{
    var $apiInstance = null;
    public function __construct()
    {
        // Inisialisasi Xendit SDK
        Configuration::setXenditKey(env("xnd_development_XJbCbVddNbUzEUZNNTXe8B1AqLS5Q0fdLoYfWShRS9wBwaWIMpHU7FtbSNE5"));
        $this->apiInstance = new InvoiceApi();            
    }
    
    public function index()
    {
                // Makanan
        $makanan = Menu::where('category', 'makanan')->latest()->paginate(5);
        // Minuman
        $minuman = Menu::where('category', 'minuman')->latest()->paginate(5);
        // Snack
        $snack = Menu::where('category', 'snack')->latest()->paginate(5);
        $order = session()->get('order', []);
        return view('menu', compact('order', 'makanan','minuman','snack'));
    }

    public function add(Request $request)
    {
        $menu_id = $request->input('menu_id');
        $item = $request->input('item');
        $price = $request->input('price');

        $order = session()->get('order', []);
        if (isset($order[$menu_id])) {
            $order[$menu_id]['quantity']++;
        } else {
            $order[$menu_id] = ['menu_id' => $menu_id, 'name' => $item, 'price' => $price, 'quantity' => 1];
        }

        session()->put('order', $order);
        return response()->json($order)
                 ->header('Content-Type', 'application/json; charset=UTF-8');

    }

    public function remove(Request $request)
    {
        $menu_id = $request->input('menu_id');

        $order = session()->get('order', []);
        if (isset($order[$menu_id])) {
            if ($order[$menu_id]['quantity'] > 1) {
                $order[$menu_id]['quantity']--;
            } else {
                unset($order[$menu_id]);
            }
        }

        session()->put('order', $order);
        return response()->json($order)
                 ->header('Content-Type', 'application/json; charset=UTF-8');

    }

    public function confirm(Request $request)
    {
        $total = 0;
        $items = $request->input('items');
        if (empty($items) || count($items) == 0) {
            return redirect()->back()->with('error', 'Pesanan tidak boleh kosong');
        }
    

        // Hitung total harga
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Simpan order ke database
        $order = Order::create([
            'user_id' => Auth::id(),
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'address' => $request->input('address'),
            'city' => $request->input('city'),
            'state' => $request->input('state'),
            'phone' => $request->input('phone'),            
            'total_price' => $total
        ]);

        // Simpan item ke database;
        foreach ($items as $item) {
            
            $order->items()->create([
                'menu_id' => $item['menu_id'],
                'nama' => $item['name'],
                'price' => $item['price']*$item['quantity'],
                'quantity' => $item['quantity']
            ]);
        }

        // Hapus data order dari sesi setelah dikonfirmasi
        session()->forget('order');

        return redirect()->route('pembayaran', $order->id);
    }

        public function batal($id)
    {
        $order = Order::findOrFail($id);


        // Hapus order
        $order->delete();

        return redirect('/menu')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function showPaymentPage($id)
    {
        
        $clean_id = preg_replace('/[^0-9]/', '', $id);

        $order = Order::with('items.menu')->findOrFail($id);   
        $pembayaran = Pembayaran::where('order_id', $id)->first();             
        return view('pembayaran', compact('order', 'pembayaran'));
    }

    public function bayar($id)
{
    $order = Order::findOrFail($id);

    // Konfigurasi API key pada setiap request
    Configuration::setXenditKey(env('XENDIT_API_KEY'));
    $config = new Configuration();
    $config->setApiKey(env('XENDIT_API_KEY'));

    // Inisialisasi API
    $apiInstance = new InvoiceApi();

    $external_id = 'order-' . $order->id;

    try {
        // Buat invoice
        $createInvoiceRequest = new CreateInvoiceRequest([
            'external_id' => $external_id,
            'payer_email' => $order->email,
            'description' => 'Pembayaran untuk Order #' . $order->id,
            'amount' => $order->total_price,
            'success_redirect_url' => route('pembayaran.success', $external_id),
            'callback_url' => 'https://your-callback-url.com/xendit/callback',
        ]);

        $result = $apiInstance->createInvoice($createInvoiceRequest);

        // Simpan data pembayaran ke database
        $pembayaran = new Pembayaran();
        $pembayaran->order_id = $order->id;
        $pembayaran->external_id = $external_id;
        $pembayaran->invoice_url = $result->getInvoiceUrl();
        $pembayaran->status = 'PENDING';
        $pembayaran->save();

        return redirect($result->getInvoiceUrl());

    } catch (XenditException $e) {
        return back()->withErrors(['error' => 'Gagal membuat invoice: ' . $e->getMessage()]);
    }
}

    public function XenditCallback(Request $request)
    {        
        Configuration::setXenditKey(env("XENDIT_API_KEY"));
        $apiInstance = new InvoiceApi();
        $result = $apiInstance->getInvoices(null, $request->external_id);

        //get data
        $Pembayaran = Pembayaran::where('external_id', $request->external_id)->firstorFail();        

        if ($Pembayaran->status == 'paid'){
            return response()->json(['Pembayaran sudah berhasiil']);
        }

        //update status
        $Pembayaran->status = strtolower($result[0]['status']);
        $Pembayaran->save();
        return response()->json(['Pembayaran berhasil']);        
    }

    // public function XenditCallback(Request $request)
    // {
    //     $xCallbackToken = $request->header('X-Callback-Token');
    //     $expectedToken = env('XENDIT_CALLBACK_TOKEN');
    
    //     // Log untuk memastikan token diterima
    //     \Log::info('Received X-Callback-Token:', ['token' => $xCallbackToken]);
    
    //     if ($xCallbackToken !== $expectedToken) {
    //         \Log::warning('Invalid callback token received:', ['token' => $xCallbackToken]);
    //         return response()->json(['message' => 'Unauthorized.'], 401);
    //     }
    
    //     Configuration::setXenditKey(env("XENDIT_API_KEY"));
    //     $apiInstance = new InvoiceApi();
    //     $result = $apiInstance->getInvoices(null, $request->external_id);
    
    //     $Pembayaran = Pembayaran::where('external_id', $request->external_id)->firstorFail();        
    
    //     if ($Pembayaran->status == 'paid'){
    //         return response()->json(['Pembayaran sudah berhasil']);
    //     }
    
    //     $Pembayaran->status = strtolower($result[0]['status']);
    //     $Pembayaran->save();
        
    //     return response()->json(['Pembayaran berhasil']);        
    // }
    
    public function generateNota($id)
    {
        $pembayaran = Pembayaran::where('order_id', $id)->firstOrFail();
        $order = Order::findOrFail($pembayaran->order_id); // sesuaikan dengan relasi

        $pdf = Pdf::loadView('nota', compact('order', 'pembayaran'));
        return $pdf->download('nota-pembayaran-' . $order->id . '.pdf');
        // return view('nota', compact('order', 'pembayaran'));
        
    }

    public function afterPaymentPage($external_id)
    {
        
        //get data
        $Pembayaran = Pembayaran::where('external_id', $external_id)->firstorFail();        

        //update status
        $Pembayaran->status = 'PAID';
        $Pembayaran->save();
        
        $clean_id = preg_replace('/[^0-9]/', '', $external_id);

        $order = Order::with('items.menu')->findOrFail($clean_id);   
        $pembayaran = Pembayaran::where('order_id', $clean_id)->first();             
        return view('pembayaran', compact('order', 'pembayaran'))->with('success', 'Pembayaran berhasil, silahkan cetak nota');
    }


    // admin order
    public function adminorder() {
        $orders = Order::with('bayar')->get();
            
        return view('admin.admin', compact('orders')); } 

    public function showorder($id) { 
        $order = Order::findOrFail($id); 
        $orderItems = OrderItem::with('menu')-> where('order_id', $id)->get(); 
        return view('admin.order', compact('order', 'orderItems')); 
    }

    public function destroy($id)
    {
        $order = Order::find($id);


        if (!$order) {
            return redirect()->back()->withErrors(['error' => 'Order tidak ditemukan']);
        }

        // Hapus semua item terkait order
        $order->items()->delete();
        $order->bayar()->delete();

        // Hapus order
        $order->delete();

        return redirect()->back()->with('success', 'Order dan item terkait berhasil dihapus.');
    }
}
