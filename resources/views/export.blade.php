<table>
    <caption>Data Export</caption>
    <thead>
        <tr>
            <th style="font-size: 14px;" id="title" colspan={{ count($headers) + 1 }}><b>{{ $title }}</b></th>
        </tr>
        <tr>
            <th style="border:1px solid black;margin-left:auto;margin-right:auto;" id="{{ 'header-no' }}"><b>No.</b></th>
            @foreach ($headers as $key => $header)
                <th style="border:1px solid black;margin-left:auto;margin-right:auto;" id="{{ 'header-' . $key }}">
                <b>{{ $header }}</b></th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @php
            $total = 0;
        @endphp
        @foreach ($data as $datumKey => $datum)
            <tr>
                <td>{{ $datumKey + 1 }}</td>
                @foreach ($headers as $key => $header)
                    @php
                        $fill = $datum;
                        $text = explode('.', $key);
                        foreach ($text as $chain) {
                            $fill = $fill->{$chain};
                        }
                        if (!empty($grandTotal) && $grandTotal == $key) {
                            $total += $fill;
                        }
                    @endphp
                    <td>{{ empty($fill) ? '-' : $fill }}</td>
                @endforeach
            </tr>
        @endforeach
        @if (!empty($grandTotal))
            <tr>
                @foreach ($headers as $key => $header)
                    @if ($key === array_key_last($headers))
                        <td></td>
                        <td>Total : {{ $total }}</td>
                    @else
                        <td></td>
                    @endif
                @endforeach
            </tr>
        @endif
        ody>
</table>
