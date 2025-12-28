<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["role"] !== "admin") {
    header("Location: auth/form_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Kelembapan Tanah</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-green-50 to-green-100 text-gray-900 min-h-screen flex flex-col items-center justify-center p-6">

    <!-- Navbar -->
    <nav class="w-full bg-white shadow-md rounded-2xl p-4 mb-6">
        <div class="max-w-4xl mx-auto flex items-center justify-between relative">
            <div class="text-2xl font-bold text-green-600">🌿 Greenhouse</div>

            <button id="menuToggle" class="lg:hidden text-2xl text-gray-700 focus:outline-none">☰</button>

            <div id="menuLinks"
                class="fixed top-0 right-0 h-full w-64 bg-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out
                lg:translate-x-0 lg:static lg:h-auto lg:w-auto lg:flex lg:items-center lg:gap-4 lg:bg-transparent lg:shadow-none p-6 lg:p-0 z-40
                flex-col gap-4 lg:flex-row hidden ">

                <div class="flex flex-col gap-4 lg:flex-row">
                    <a href="transkripdata.php"
                        class="text-sm px-4 py-2 bg-green-600 text-white hover:bg-green-700 transition text-center w-full lg:w-auto rounded">
                        Transkrip Data
                    </a>
                    <a href="history.php"
                        class="text-sm px-4 py-2 bg-green-600 text-white hover:bg-green-700 transition text-center w-full lg:w-auto mt-2 lg:mt-0 rounded">
                        Lihat Riwayat
                    </a>
                    <a href="auth/logout.php"
                        class="text-sm px-4 py-2 bg-green-600 text-white hover:bg-green-700 transition text-center w-full lg:w-auto mt-2 lg:mt-0 rounded">
                        🔓 Logout
                    </a>
                </div>

                <div class="lg:hidden mt-[250px] flex justify-start pl-[-200px] ">
                    <button id="closeSidebar"
                        class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center hover:bg-gray-400">
                        ➡️
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl p-4 sm:p-6 mx-auto">
        <div id="infoKelembapan"
            class="text-base sm:text-lg font-semibold mb-4 text-gray-800 bg-gray-100 p-3 rounded-lg shadow-inner">
            🌡️ Nilai: - | Kelembapan: -%
        </div>

        <div class="relative w-full overflow-x-auto">
            <div style="min-width: 800px;">
                <canvas id="grafikKelembapan" class="w-full h-64 sm:h-80"></canvas>
            </div>
        </div>
    </div>

    

    <!-- Script -->
    <script>
        const menuToggle = document.getElementById("menuToggle");
        const menuLinks = document.getElementById("menuLinks");

        let menuOpen = false;
        menuToggle.addEventListener("click", () => {
            menuOpen = !menuOpen;
            if (menuOpen) {
                menuLinks.classList.remove("hidden");
                menuLinks.classList.add("flex-col", "gap-4");
                menuLinks.classList.remove("lg:flex-row");
                setTimeout(() => menuLinks.classList.remove("translate-x-full"), 10);
            } else {
                menuLinks.classList.add("translate-x-full");
                setTimeout(() => {
                    menuLinks.classList.add("hidden");
                    menuLinks.classList.remove("flex-col", "gap-4");
                    menuLinks.classList.add("lg:flex-row");
                }, 300);
            }
        });

        document.getElementById("closeSidebar").addEventListener("click", () => {
            menuLinks.classList.add("translate-x-full");
            setTimeout(() => menuLinks.classList.add("hidden"), 300);
            menuOpen = false;
        });

        document.addEventListener('click', function (event) {
            const isClickInside = menuLinks.contains(event.target) || menuToggle.contains(event.target);
            if (!isClickInside && menuOpen) {
                menuLinks.classList.add("translate-x-full");
                setTimeout(() => {
                    menuLinks.classList.add("hidden");
                    menuLinks.classList.remove("flex-col", "gap-4");
                    menuLinks.classList.add("lg:flex-row");
                }, 300);
                menuOpen = false;
            }
        });

        const ctx = document.getElementById('grafikKelembapan').getContext('2d');
        let labels = JSON.parse(localStorage.getItem('labels')) || [];
        let values = JSON.parse(localStorage.getItem('values')) || [];

        const chartConfig = {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nilai Kelembapan',
                    data: values,
                    borderColor: 'green',
                    backgroundColor: 'rgba(0,128,0,0.1)',
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                animation: false,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: ctx => {
                                const nilai = ctx.parsed.y;
                                const persen = (100 - (nilai / 1023) * 100).toFixed(2);
                                return `Nilai: ${nilai} (${persen}%)`;
                            }
                        }
                    },
                    legend: {
                        display: true,
                        labels: { color: 'black' }
                    }
                },
                scales: {
                    x: {
                        title: { display: true, text: 'Waktu', color: 'black' },
                        ticks: { color: 'black' },
                        grid: { color: 'rgba(0, 0, 0, 0.1)' }
                    },
                    y: {
                        title: { display: true, text: 'Nilai Sensor & Kelembapan (%)', color: 'black' },
                        ticks: { color: 'black', stepSize: 300 },
                        grid: { color: 'rgba(0, 0, 0, 0.1)' },
                        min: 0,
                        max: 1023
                    }
                }
            }
        };

        const chart = new Chart(ctx, chartConfig);

        function formatWaktu(waktuServer) {
            const waktu = new Date(waktuServer);
            return waktu.toLocaleTimeString('id-ID', { hour12: false });
        }

        function ubahBackgroundBerdasarkanKelembapan(persen) {
            const body = document.body;
            if (persen < 30) body.style.backgroundColor = '#f29c32ff';
            else if (persen > 80) body.style.backgroundColor = '#0ee55dff';
            else body.style.backgroundColor = '';
        }

        setInterval(() => {
            fetch('getdata.php')
                .then(res => res.json())
                .then(json => {
                    if (json.nilai && json.waktu) {
                        const waktuLabel = formatWaktu(json.waktu);
                        const nilai = parseInt(json.nilai);
                        const persen = (100 - (nilai / 1023) * 100).toFixed(2);

                        chartConfig.data.labels.push(waktuLabel);
                        chartConfig.data.datasets[0].data.push(nilai);

                        if (chartConfig.data.labels.length > 10) {
                            chartConfig.data.labels.shift();
                            chartConfig.data.datasets[0].data.shift();
                        }

                        localStorage.setItem('labels', JSON.stringify(chartConfig.data.labels));
                        localStorage.setItem('values', JSON.stringify(chartConfig.data.datasets[0].data));

                        chart.update();
                        document.getElementById('infoKelembapan').innerText = `🌡️ Nilai: ${nilai} | Kelembapan: ${persen}%`;
                        ubahBackgroundBerdasarkanKelembapan(persen);
                    }
                });
        }, 60000);
    </script>
</body>

</html>
