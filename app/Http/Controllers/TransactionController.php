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
        $transaction = Transaction::create($validated);
        return response()->json($transaction);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $validated = $this->validatedFormData($request);
        $transaction->update($validated);
        return response()->json($transaction);
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();
        return response()->json([
            'success' => true,
            'message' => "Transaction deleted successfully!"
        ]);
    }

    private function validatedFormData(Request $request): array
    {
        return $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where('type', $request->type)
            ],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
            'type' => ['required', 'string', 'in:expense,income'],
            'transaction_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:1000']
        ]);
    }
}
