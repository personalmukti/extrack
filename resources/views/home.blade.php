<x-volt-app title="Dashboard">
    {{-- ===== Semantic UI CSS ===== --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/semantic-ui@2.5.0/dist/semantic.min.css" />

    <div class="ui container" style="margin-top:2rem;margin-bottom:3rem;">
        @php
        // Dummy stats – ganti dengan query real nanti (tanpa ledger_entries)
        $stat = (object)[
        'income' => 7250000,
        'expense' => 4125000,
        'saving' => 1500000,
        ];
        $stat->balance = $stat->income - $stat->expense;
        function rupiah($n){ return 'Rp ' . number_format($n,0,',','.'); }

        $dummyExpenses = [
        ['tanggal'=>'2025-10-03','kategori'=>'Makan','deskripsi'=>'Nasi goreng','jumlah'=>25000,'sumber'=>'Dompet'],
        ['tanggal'=>'2025-10-03','kategori'=>'Transport','deskripsi'=>'Bensin','jumlah'=>65000,'sumber'=>'BCA'],
        ['tanggal'=>'2025-10-04','kategori'=>'Hiburan','deskripsi'=>'Spotify','jumlah'=>54000,'sumber'=>'BCA'],
        ['tanggal'=>'2025-10-05','kategori'=>'Tagihan','deskripsi'=>'Internet','jumlah'=>350000,'sumber'=>'BRI'],
        ['tanggal'=>'2025-10-06','kategori'=>'Kebutuhan Rumah','deskripsi'=>'Sabun & Detergen','jumlah'=>78000,'sumber'=>'Dompet'],
        ['tanggal'=>'2025-10-06','kategori'=>'Makan','deskripsi'=>'Kopi & roti','jumlah'=>42000,'sumber'=>'Dompet'],
        ];
        @endphp

        {{-- ===== Top: Stats in Cards ===== --}}
        <div class="ui four stackable cards">
            <div class="card">
                <div class="content">
                    <div class="header">Pemasukan</div>
                    <div class="meta">Total bulan ini</div>
                    <div class="description">
                        <h2 class="ui header" style="margin-top:.5rem;">{{ rupiah($stat->income) }}</h2>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="content">
                    <div class="header">Pengeluaran</div>
                    <div class="meta">Total bulan ini</div>
                    <div class="description">
                        <h2 class="ui header" style="margin-top:.5rem;">{{ rupiah($stat->expense) }}</h2>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="content">
                    <div class="header">Selisih</div>
                    <div class="meta">Pemasukan − Pengeluaran</div>
                    <div class="description">
                        <h2 class="ui header {{ $stat->balance >= 0 ? 'green' : 'red' }}" style="margin-top:.5rem;">
                            {{ rupiah($stat->balance) }}
                        </h2>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="content">
                    <div class="header">Tabungan</div>
                    <div class="meta">Akumulasi</div>
                    <div class="description">
                        <h2 class="ui header" style="margin-top:.5rem;">{{ rupiah($stat->saving) }}</h2>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Middle: Grid (Left wider table, Right quick actions) ===== --}}
        <div class="ui stackable grid" style="margin-top:2rem;">
            {{-- Left: 12 wide column (tabel dalam card) --}}
            <div class="twelve wide column">
                <div class="ui fluid card">
                    <div class="content">
                        <div class="header">Daftar Pengeluaran (Dummy)</div>
                        <div class="meta">Oktober 2025</div>
                    </div>
                    <div class="content" style="overflow-x:auto;">
                        <table class="ui compact celled table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Sumber</th>
                                    <th class="right aligned">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dummyExpenses as $row)
                                <tr>
                                    <td>{{ \Illuminate\Support\Carbon::parse($row['tanggal'])->format('d M Y') }}</td>
                                    <td>{{ $row['kategori'] }}</td>
                                    <td>{{ $row['deskripsi'] }}</td>
                                    <td>{{ $row['sumber'] }}</td>
                                    <td class="right aligned">{{ rupiah($row['jumlah']) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="right aligned">Total</th>
                                    <th class="right aligned">{{ rupiah(collect($dummyExpenses)->sum('jumlah')) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Right: 4 wide column (quick actions in a card) --}}
            <div class="four wide column">
                <div class="ui fluid card">
                    <div class="content">
                        <div class="header">Quick Actions</div>
                        <div class="meta">Aksi ringkas</div>
                    </div>
                    <div class="content">
                        <div class="ui buttons fluid">
                            <button id="btn-add-expense" class="ui green button">+ Tambah Pengeluaran</button>
                            <div class="or"></div>
                            <button class="ui blue button">+ Tambah Tabungan</button>
                        </div>
                        <div class="ui divider"></div>
                        <button class="ui yellow fluid button">Cetak Laporan Keuangan</button>
                        <div class="ui hidden divider"></div>
                        <div class="ui basic vertical fluid buttons">
                            <button class="ui button">Kelola Kategori</button>
                            <button class="ui button">Kelola Sumber Dana</button>
                        </div>
                    </div>
                    <div class="extra content">
                        <span><i class="info circle icon"></i> Semua tombol masih dummy.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== Bottom: Donut chart in a card ===== --}}
        <div class="ui fluid card" style="margin-top:2rem;">
            <div class="content">
                <div class="header">Persentase Pengeluaran per Kategori</div>
                <div class="meta">Dummy data</div>
            </div>
            <div class="content">
                <canvas id="donutByCategory" style="width:100%;height:320px;"></canvas>
            </div>
        </div>
    </div>

    {{-- ===== Modals (Semantic UI) ===== --}}
    <div id="modal-add-expense" class="ui tiny modal">
        <div class="header">Tambah Pengeluaran</div>
        <div class="content">
            <form class="ui form">
                <div class="two fields">
                    <div class="field">
                        <label>Tanggal</label>
                        <input type="date" placeholder="Tanggal">
                    </div>
                    <div class="field">
                        <label>Kategori</label>
                        <input type="text" placeholder="Kategori">
                    </div>
                </div>
                <div class="field">
                    <label>Deskripsi</label>
                    <input type="text" placeholder="Deskripsi">
                </div>
                <div class="two fields">
                    <div class="field">
                        <label>Sumber</label>
                        <input type="text" placeholder="Sumber dana">
                    </div>
                    <div class="field">
                        <label>Jumlah</label>
                        <input type="number" placeholder="0">
                    </div>
                </div>
                <div class="ui message tiny">Form masih dummy (belum submit ke controller).</div>
            </form>
        </div>
        <div class="actions">
            <div class="ui basic cancel button">Batal</div>
            <div class="ui green approve button">Simpan (Dummy)</div>
        </div>
    </div>

    {{-- ===== Scripts ===== --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/semantic-ui@2.5.0/dist/semantic.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        // Open modal (Semantic UI)
        $('#btn-add-expense').on('click', function() {
            $('#modal-add-expense').modal('show');
        });

        // Build donut from PHP dummy
        const expenses = @json($dummyExpenses);
        const byCat = {};
        expenses.forEach(e => {
            byCat[e.kategori] = (byCat[e.kategori] || 0) + Number(e.jumlah);
        });
        const labels = Object.keys(byCat);
        const values = Object.values(byCat);

        const ctx = document.getElementById('donutByCategory');
        new Chart(ctx, {
            type: 'doughnut'
            , data: {
                labels
                , datasets: [{
                    data: values
                }]
            }
            , options: {
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                    , tooltip: {
                        callbacks: {
                            label: (c) => `${c.label}: Rp ${Number(c.raw||0).toLocaleString('id-ID')}`
                        }
                    }
                }
                , cutout: '60%'
            }
        });

    </script>
</x-volt-app>
