@props(['valor'])
<span {{ $attributes->merge(['class' => 'classificacao' . (in_array($valor, ['16+', '18+']) ? ' classificacao-alta' : '')]) }}
      title="{{ $valor === 'Todos' ? 'Para todos' : 'Para maiores de ' . rtrim($valor, '+') . ' anos' }}">{{ $valor }}</span>
