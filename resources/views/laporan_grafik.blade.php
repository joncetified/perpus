<div class="content-wrapper">
    <div class="container">
        
        <div class="card-custom" style="margin-bottom: 24px;">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Laporan Grafik Peminjaman</h2>
            </div>
            
            <div style="padding: 24px;">
                <!-- Filters -->
                <form method="GET" action="/laporan/grafik" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: end; margin-bottom: 30px; background: #f9fafb; padding: 15px; border-radius: 8px;">
                    
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-size: 0.9rem; margin-bottom: 4px; display:block;">Periode</label>
                        <select name="periode" id="periodeSelector" class="form-input" onchange="this.form.submit()">
                            <option value="harian" {{ $periode == 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="mingguan" {{ $periode == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                            <option value="bulanan" {{ $periode == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="tahunan" {{ $periode == 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                        </select>
                    </div>

                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-size: 0.9rem; margin-bottom: 4px; display:block;">Tipe Grafik</label>
                        <select name="chartType" class="form-input" onchange="this.form.submit()">
                            <option value="default" {{ ($chartType ?? '') == 'default' ? 'selected' : '' }}>Default (Bar/Line)</option>
                            <option value="bar" {{ ($chartType ?? '') == 'bar' ? 'selected' : '' }}>Bar Chart</option>
                            <option value="line" {{ ($chartType ?? '') == 'line' ? 'selected' : '' }}>Line Chart</option>
                            <option value="pie" {{ ($chartType ?? '') == 'pie' ? 'selected' : '' }}>Pie Chart</option>
                            <option value="doughnut" {{ ($chartType ?? '') == 'doughnut' ? 'selected' : '' }}>Doughnut Chart</option>
                        </select>
                    </div>

                    @if($periode != 'tahunan')
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-size: 0.9rem; margin-bottom: 4px; display:block;">Tahun</label>
                        <select name="tahun" class="form-input">
                            @for($i = date('Y'); $i >= 2020; $i--)
                                <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                    @endif

                    @if($periode == 'harian')
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-size: 0.9rem; margin-bottom: 4px; display:block;">Bulan</label>
                        <select name="bulan" class="form-input">
                            @for($m=1; $m<=12; $m++)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    @endif

                    <div style="margin-bottom: 2px;">
                        <button type="submit" class="btn-custom btn-primary-custom" style="padding: 10px 20px;">
                            Tampilkan
                        </button>
                    </div>
                </form>

                <!-- Canvas -->
                <div style="position: relative; height: 50vh; width: 100%;">
                    <canvas id="loanChart"></canvas>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Load Chart.js from CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Data from Controller
        const labels = @json($labels);
        const dataValues = @json($dataGraph);
        const chartTitle = @json($title);
        const periode = @json($periode);
        const chartType = @json($chartType ?? 'bar'); // Passed from controller or default

        // Define Colors based on Period
        let backgroundColors = [];
        let borderColors = [];
        
        // Generate colors for Pie Chart or just single color for Bar/Line
        const baseColors = [
            'rgba(255, 99, 132, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(75, 192, 192, 0.7)',
            'rgba(153, 102, 255, 0.7)',
            'rgba(255, 159, 64, 0.7)',
            'rgba(199, 199, 199, 0.7)',
        ];

        if (chartType === 'pie' || chartType === 'doughnut') {
            // Assign different colors for each data point
            for(let i=0; i<dataValues.length; i++) {
                backgroundColors.push(baseColors[i % baseColors.length]);
                borderColors.push(baseColors[i % baseColors.length].replace('0.7', '1'));
            }
        } else {
            // Standard Single Color logic from before
            let barColor = 'rgba(59, 130, 246, 0.7)'; // Default Blue
            let borderColor = 'rgba(59, 130, 246, 1)';
            
            if (periode == 'harian') {
                barColor = 'rgba(16, 185, 129, 0.7)'; // Green
                borderColor = 'rgba(16, 185, 129, 1)';
            } else if (periode == 'tahunan') {
                barColor = 'rgba(245, 158, 11, 0.7)'; // Orange
                borderColor = 'rgba(245, 158, 11, 1)';
            }
            // Fill array with same color
            backgroundColors = barColor; // ChartJS accepts single string for dataset if all same
            borderColors = borderColor;
        }

        const ctx = document.getElementById('loanChart').getContext('2d');
        
        new Chart(ctx, {
            type: chartType === 'default' ? (periode === 'tahunan' || periode === 'bulanan' ? 'bar' : 'line') : chartType,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: dataValues,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 1,
                    fill: (chartType === 'line' || (chartType === 'default' && periode !== 'tahunan' && periode !== 'bulanan')) ? true : false,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: (chartType === 'pie' || chartType === 'doughnut') ? {} : { // No scales for Pie
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        title: { display: true, text: 'Jumlah Buku Dipinjam' },
                        suggestedMax: 5
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: chartTitle,
                        font: { size: 18 }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) { // For bar/line
                                    label += context.parsed.y + ' Buku';
                                } else if (context.parsed !== null) { // For pie (data is direct)
                                    label += context.parsed + ' Buku';
                                }
                                return label;
                            }
                        }
                    },
                    legend: {
                        display: (chartType === 'pie' || chartType === 'doughnut') 
                    }
                }
            }
        });
    });
</script>
