<div>
    <h1>Portofolio by WinandaDev</h1>

    <p>nama: {{ $nama }}</p>
    <p>nim: {{ $nim }}</p>

    <h3>Skill:</h3>
    <ul>
        @foreach ($skill as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ul>

    <h3>Project:</h3>
    <ul>
        @foreach ($project as $item)
            <li>
                <p><strong>{{ $item['nama'] }}</strong></p>
                <img src="{{ $item['image'] }}" alt="{{ $item['nama'] }}" width="300px">
            </li>
        @endforeach
    </ul>
</div>
