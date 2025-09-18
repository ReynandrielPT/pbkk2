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
            'expression' => $request->old('expression', null),
            'result' => $request->old('result', null),
            'a' => $request->old('a', null),
            'b' => $request->old('b', null),
            'op' => $request->old('op', null)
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

        if (empty($history) || $history[0]['expression'] !== $expression || $history[0]['result'] !== $result) {
            array_unshift($history, [
                'expression' => $expression,
                'result' => $result,
                'a' => (string)$a,
                'b' => (string)$b,
                'op' => $data['op'],
                'saved' => false,
                'time' => now()->toDateTimeString()
            ]);
            $history = array_slice($history, 0, 50);
            $request->session()->put('calc_history', $history);
        }

        return redirect()->route('calculator')->withInput([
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
        
        $exists = History::where('user_id', $user->id)
                     ->where('expression', $data['expression'])
                     ->where('result', $data['result'])
                     ->exists();

        if (!$exists) {
            History::create([
                'user_id' => $user->id,
                'expression' => $data['expression'],
                'result' => $data['result']
            ]);
        }

        $sessionHistory = $request->session()->get('calc_history', []);
        foreach ($sessionHistory as $i => $h) {
            if ($h['expression'] === $data['expression'] && $h['result'] === $data['result']) {
                $sessionHistory[$i]['saved'] = true;
                break;
            }
        }
        $request->session()->put('calc_history', $sessionHistory);

        return redirect()->route('calculator')->with('status', 'History Saved!');
    }

    public function recover(Request $request, $index)
    {
        $sessionHistory = $request->session()->get('calc_history', []);
        if (isset($sessionHistory[$index])) {
            $recovered = $sessionHistory[$index];
            return redirect()->route('calculator')->withInput($recovered);
        }
        return redirect()->route('calculator');
    }

    public function deleteSessionHistory(Request $request, $index)
    {
        $sessionHistory = $request->session()->get('calc_history', []);
        if (isset($sessionHistory[$index])) {
            array_splice($sessionHistory, $index, 1);
            $request->session()->put('calc_history', $sessionHistory);
        }
        return redirect()->route('calculator');
    }

    public function recoverSavedHistory(Request $request, $id)
    {
        $history = History::findOrFail($id);
        
        $parts = explode(' ', $history->expression);
        $a = $parts[0];
        $opSymbol = $parts[1];
        $b = $parts[2];

        $opMap = [
            '+' => '+',
            '-' => '-',
            '×' => '*',
            '÷' => '/'
        ];

        $op = $opMap[$opSymbol] ?? null;

        $recoveredData = [
            'a' => $a,
            'b' => $b,
            'op' => $op,
            'expression' => $history->expression,
            'result' => $history->result
        ];

        return redirect()->route('calculator')->withInput($recoveredData);
    }

    public function deleteSavedHistory(Request $request, $id)
    {
        $history = History::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $history->delete();

        return redirect()->route('calculator')->with('status', 'Saved history deleted.');
    }
}