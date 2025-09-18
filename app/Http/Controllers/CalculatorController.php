<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\History;

class CalculatorController extends Controller
{
    public function index(Request $request)
    {
        $sessionHistory = $request->session()->get('calc_history', []);
        $savedHistory = [];
        if (Auth::check()) {
            $savedHistory = Auth::user()->histories()->latest()->take(50)->get();
        }
        return view('calculator.index', [
            'sessionHistory' => $sessionHistory,
            'savedHistory' => $savedHistory,
            'expression' => null,
            'result' => null,
            'a' => null,
            'b' => null,
            'op' => null
        ]);
    }

    public function calculate(Request $request)
    {
        $data = $request->validate([
            'a' => 'required',
            'b' => 'required',
            'op' => 'required'
        ]);

        $a = $data['a'];
        $b = $data['b'];
        if (!is_numeric($a) || !is_numeric($b)) {
            return back()->withErrors(['input' => 'Masukkan angka yang valid'])->withInput();
        }

        $a = (float) $a;
        $b = (float) $b;

        if ($data['op'] === '+') {
            $res = $a + $b;
            $symbol = '+';
        } elseif ($data['op'] === '-') {
            $res = $a - $b;
            $symbol = '-';
        } elseif ($data['op'] === '*') {
            $res = $a * $b;
            $symbol = '×';
        } elseif ($data['op'] === '/') {
            if ($b == 0) {
                return back()->withErrors(['input' => 'Division by zero'])->withInput();
            }
            $res = $a / $b;
            $symbol = '÷';
        } else {
            return back()->withErrors(['op' => 'Operator tidak valid'])->withInput();
        }

        $expression = "{$a} {$symbol} {$b}";
        $result = (string) $res;

        $history = $request->session()->get('calc_history', []);
        array_unshift($history, [
            'expression' => $expression,
            'result' => $result,
            'saved' => false,
            'time' => now()->toDateTimeString()
        ]);
        $history = array_slice($history, 0, 50);
        $request->session()->put('calc_history', $history);

        $savedHistory = [];
        if (Auth::check()) {
            $savedHistory = Auth::user()->histories()->latest()->take(50)->get();
        }

        return view('calculator.index', [
            'sessionHistory' => $history,
            'savedHistory' => $savedHistory,
            'expression' => $expression,
            'result' => $result,
            'a' => (string)$a,
            'b' => (string)$b,
            'op' => $data['op']
        ]);
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'expression' => 'required|string',
            'result' => 'required|string'
        ]);

        $user = Auth::user();
        if (!$user) {
            return back()->withErrors(['auth' => 'You must be logged in to save history']);
        }

        $history = History::create([
            'user_id' => $user->id,
            'expression' => $data['expression'],
            'result' => $data['result']
        ]);

        $sessionHistory = $request->session()->get('calc_history', []);
        foreach ($sessionHistory as $i => $h) {
            if ($h['expression'] === $data['expression'] && $h['result'] === $data['result']) {
                $sessionHistory[$i]['saved'] = true;
                $sessionHistory[$i]['saved_id'] = $history->id;
                break;
            }
        }
        $request->session()->put('calc_history', $sessionHistory);

        return redirect()->route('calculator')->with('status', 'Saved');
    }
}
