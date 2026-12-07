<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::latest()->get();
        return response()->json($transactions);
    }

    public function store(Request $request)
    {
        $validated = $this->validatedFormData($request);
        return response()->json($validated);
    }

    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    public function delete(Transaction $transaction)
    {
        //
    }

    private function validatedFormData(Request $request): array
    {
        return $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id'
            ],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
            'type' => ['required', 'string', 'in:income,expense'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string']
        ]);
    }
}
