<html>
<body>
    <h2>Low Inventory Alert</h2>
    <p>The following inventory items are below the reorder threshold:</p>
    <ul>
        @foreach($items as $item)
            <li>{{ $item->name ?? ($item['name'] ?? 'Unknown') }} - Quantity: {{ $item->quantity ?? ($item['quantity'] ?? 'N/A') }} @if(isset($item->branch) && $item->branch) (Branch: {{ $item->branch->name }}) @elseif(isset($item['branch']) && is_array($item['branch'])) (Branch: {{ $item['branch']['name'] ?? 'N/A' }}) @endif</li>
        @endforeach
    </ul>
    <p>Please reorder supplies as needed.</p>
</body>
</html>