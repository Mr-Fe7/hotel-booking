<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\RequestRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->is_admin) {
            return redirect()->route('admin.index');
        }

        return view('client.index', ['items' => Item::orderBy('title')->get()]);
    }

    public function orderForm(Request $request, Item $item): View
    {
        abort_if($request->user()->is_admin, 403);

        return view('client.order', compact('item'));
    }

    public function store(Request $request, Item $item): RedirectResponse
    {
        abort_if($request->user()->is_admin, 403);
        $data = $request->validate([
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'nights' => ['required', 'integer', 'min:1', 'max:4294967295'],
        ]);
        RequestRecord::create($data + [
            'user_id' => $request->user()->id,
            'item_id' => $item->id,
            'item_title' => $item->title,
            'status' => 'Подтверждено',
        ]);

        return redirect()->route('home')->with('success', 'Бронирование оформлено.');
    }

    public function admin(Request $request): View
    {
        abort_unless($request->user()->is_admin, 403);

        return view('admin.index', [
            'items' => Item::orderBy('title')->get(),
        ]);
    }
}
