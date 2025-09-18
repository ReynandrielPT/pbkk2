@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <div class="card">
      <div class="card-body p-3">
        <h3 class="card-title mb-3 text-center">Calculator</h3>
        <form id="calcForm" method="POST" action="{{ route('calculator.calc') }}">
          @csrf
          <input type="hidden" name="a" id="inputA" value="{{ $a ?? '' }}">
          <input type="hidden" name="b" id="inputB" value="{{ $b ?? '' }}">
          <input type="hidden" name="op" id="inputOp" value="{{ $op ?? '' }}">
          <div class="row">
            <div class="col-md-7">
              <div class="calculator">
                <div class="display-wrap mb-2">
                  <input id="display" class="form-control text-end fs-4" readonly value="{{ old('result', $expression ?? '0') }}">
                </div>
                <div class="btn-grid">
                  <button type="button" class="btn btn-light btn-lg btn-key" data-action="clear">C</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-action="del">DEL</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-action="percent">%</button>
                  <button type="button" class="btn btn-warning btn-lg btn-op" data-op="/">÷</button>

                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="7">7</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="8">8</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="9">9</button>
                  <button type="button" class="btn btn-warning btn-lg btn-op" data-op="*">×</button>

                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="4">4</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="5">5</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="6">6</button>
                  <button type="button" class="btn btn-warning btn-lg btn-op" data-op="-">−</button>

                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="1">1</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="2">2</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit="3">3</button>
                  <button type="button" class="btn btn-warning btn-lg btn-op" data-op="+">+</button>

                  <button type="button" class="btn btn-light btn-lg btn-key wide" data-digit="0">0</button>
                  <button type="button" class="btn btn-light btn-lg btn-key" data-digit=".">.</button>
                  <button type="button" class="btn btn-success btn-lg btn-eq" data-action="equal">=</button>
                </div>
              </div>
              <div class="mt-2">
                @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger">
                  <ul class="mb-0">
                    @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                    @endforeach
                  </ul>
                </div>
                @endif
              </div>
            </div>

            <div class="col-md-5">
              <div class="card mb-2">
                <div class="card-body p-2">
                  <h6 class="mb-2">Session History</h6>
                  <div style="max-height:320px; overflow:auto;">
                    @if(!empty($sessionHistory))
                      @foreach($sessionHistory as $index => $h)
                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                          <div>
                            <div>{{ $h['expression'] }} = <strong>{{ $h['result'] }}</strong></div>
                            <small class="text-muted">{{ $h['time'] }}</small>
                          </div>
                          <div class="text-end">
                            <div class="btn-group">
                                <a href="{{ route('calculator.recover', $index) }}" class="btn btn-sm btn-outline-info">Recover</a>
                                @if(!$h['saved'])
                                <form method="POST" action="{{ route('calculator.save') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="expression" value="{{ $h['expression'] }}">
                                    <input type="hidden" name="result" value="{{ $h['result'] }}">
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Save</button>
                                </form>
                                @endif
                                <a href="{{ route('calculator.session.delete', $index) }}" class="btn btn-sm btn-outline-danger">Delete</a>
                            </div>
                          </div>
                        </div>
                      @endforeach
                    @else
                      <div class="text-muted">No session history</div>
                    @endif
                  </div>
                </div>
              </div>

              <div class="card">
                <div class="card-body p-2">
                  <h6 class="mb-2">Saved History</h6>
                  <div style="max-height:320px; overflow:auto;">
                    @if(!empty($savedHistory) && $savedHistory->count())
                      @foreach($savedHistory as $s)
                        <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                          <div>
                            <div>{{ $s->expression }} = <strong>{{ $s->result }}</strong></div>
                            <small class="text-muted">{{ $s->created_at }}</small>
                          </div>
                          <div class="text-end">
                               <div class="btn-group">
                                  <a href="{{ route('calculator.saved.recover', $s->id) }}" class="btn btn-sm btn-outline-info">Recover</a>
                                  <a href="{{ route('calculator.saved.delete', $s->id) }}" class="btn btn-sm btn-outline-danger">Delete</a>
                              </div>
                          </div>
                        </div>
                      @endforeach
                    @else
                      <div class="text-muted">No saved history</div>
                    @endif
                  </div>
                </div>
              </div>

            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
.calculator { max-width: 380px; margin: 0 auto; }
.display-wrap input { height: 70px; background:#f8f9fa; border-radius:6px; padding:10px; }
.btn-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap:10px; }
.btn-key { background: #f1f3f5; border: 1px solid #e6e9ee; }
.btn-op { color:#fff; }
.btn-eq { grid-column: 4 / 5; }
.btn-key.wide { grid-column: 1 / 3; text-align: start; padding-left: 1.5rem; }
@media (max-width: 767px) {
  .calculator { max-width: 100%; }
  .display-wrap input { height: 60px; font-size: 1.6rem; }
}
</style>

<script>
(function(){
  const display = document.getElementById('display');
  const inputA = document.getElementById('inputA');
  const inputB = document.getElementById('inputB');
  const inputOp = document.getElementById('inputOp');
  const form = document.getElementById('calcForm');

  const initialA = @json(old('a', $a ?? ''));
  const initialB = @json(old('b', $b ?? ''));
  const initialOp = @json(old('op', $op ?? ''));
  const initialExpression = @json(old('expression', $expression ?? ''));
  const initialResult = @json(old('result', $result ?? ''));


  let a = '';
  let b = '';
  let op = '';
  let entering = 'a';

  function updateDisplay(val){
    display.value = val;
  }

  function initFromServer(){
    if (initialExpression) {
        if(initialResult) {
            updateDisplay(initialResult);
        } else {
            updateDisplay(initialExpression);
        }
    }
    if (initialA !== '') {
      a = initialA;
      inputA.value = a;
      entering = 'b';
    }
    if (initialB !== '') {
      b = initialB;
      inputB.value = b;
    }
    if (initialOp !== '') {
      op = initialOp;
      inputOp.value = op;
    }
  }

  function clearAll(){
    a = '';
    b = '';
    op = '';
    entering = 'a';
    updateDisplay('0');
    inputA.value = '';
    inputB.value = '';
    inputOp.value = '';
  }

  function pressDigit(d){
    if (entering === 'a') {
      if (d === '.' && a.includes('.')) return;
      a = (a === '0' && d !== '.') ? d : a + d;
      if (a === '') a = d;
      updateDisplay(a);
      inputA.value = a;
    } else {
      if (d === '.' && b.includes('.')) return;
      b = (b === '0' && d !== '.') ? d : b + d;
      if (b === '') b = d;
      updateDisplay(b);
      inputB.value = b;
    }
  }

  function pressOperator(opSymbol){
    if (a === '') a = '0';
    if (entering === 'b' && b !== '') {
      submitCalc();
      return;
    }
    op = opSymbol;
    entering = 'b';
    inputOp.value = op;
    updateDisplay(a + ' ' + displayOp(op));
  }

  function displayOp(o){
    if (o === '*') return '×';
    if (o === '/') return '÷';
    return o;
  }

  function pressDel(){
    if (entering === 'a') {
      a = a.slice(0, -1);
      if (a === '') updateDisplay('0'); else updateDisplay(a);
      inputA.value = a;
    } else {
      b = b.slice(0, -1);
      if (b === '') updateDisplay('0'); else updateDisplay(b);
      inputB.value = b;
    }
  }

  function pressPercent(){
    if (entering === 'a' && a) {
      a = String(parseFloat(a) / 100);
      updateDisplay(a);
      inputA.value = a;
    } else if (entering === 'b' && b) {
      b = String(parseFloat(b) / 100);
      updateDisplay(b);
      inputB.value = b;
    }
  }

  function submitCalc(){
    if (a === '') a = '0';
    if (op === '' && b === '') {
      updateDisplay(a);
      return;
    }
    if (b === '') b = a;
    inputA.value = a;
    inputB.value = b;
    inputOp.value = op || '+';
    form.submit();
  }

  document.querySelectorAll('[data-digit]').forEach(bt=>{
    bt.addEventListener('click', ()=> pressDigit(bt.dataset.digit));
  });

  document.querySelectorAll('.btn-op').forEach(bt=>{
    bt.addEventListener('click', ()=> pressOperator(bt.dataset.op));
  });

  document.querySelectorAll('[data-action="clear"]').forEach(bt=>{
    bt.addEventListener('click', ()=> clearAll());
  });

  document.querySelectorAll('[data-action="del"]').forEach(bt=>{
    bt.addEventListener('click', ()=> pressDel());
  });

  document.querySelectorAll('[data-action="percent"]').forEach(bt=>{
    bt.addEventListener('click', ()=> pressPercent());
  });

  document.querySelectorAll('.btn-eq').forEach(bt=>{
    bt.addEventListener('click', ()=> submitCalc());
  });

  initFromServer();
})();
</script>
@endsection