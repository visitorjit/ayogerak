<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Booking AyoGerak</title>

    <script>
        function printPage() {
            window.print();
        }
    </script>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0;
            padding:40px;
        }

        .container{
            max-width:800px;
            margin:auto;
            background:white;
            padding:40px;
            border-radius:10px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
        }

        .title{
            text-align:center;
            margin-bottom:30px;
        }

        .title h1{
            margin:0;
            color:#222;
        }

        .title p{
            color:#666;
        }

        .info{
            margin-top:20px;
        }

        .info table{
            width:100%;
            border-collapse:collapse;
        }

        .info td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        .label{
            width:200px;
            font-weight:bold;
        }

        .footer{
            margin-top:40px;
            text-align:center;
            color:#777;
        }

        .print-btn{
            margin-top:30px;
            text-align:center;
        }

        .print-btn button{
            background:#4f46e5;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:8px;
            cursor:pointer;
            font-size:16px;
        }

        .print-btn button:hover{
            background:#4338ca;
        }

        @media print {

            .print-btn{
                display:none;
            }

            body{
                background:white;
            }

            .container{
                box-shadow:none;
            }

        }

    </style>

</head>
<body>

    <div class="container">

        <div class="title">

            <h1>BUKTI BOOKING AYOGERAK</h1>

            <p>
                Bukti keikutsertaan room olahraga
            </p>

        </div>

        <div class="info">

            <table>

                <tr>
                    <td class="label">Nama User</td>
                    <td>{{ $booking->user->name }}</td>
                </tr>

                <tr>
                    <td class="label">Email</td>
                    <td>{{ $booking->user->email }}</td>
                </tr>

                <tr>
                    <td class="label">Nama Room</td>
                    <td>{{ $booking->room->nama_room }}</td>
                </tr>

                <tr>
                    <td class="label">Olahraga</td>
                    <td>{{ $booking->room->olahraga }}</td>
                </tr>

                <tr>
                    <td class="label">Lokasi</td>
                    <td>{{ $booking->room->lokasi }}</td>
                </tr>

                <tr>
                    <td class="label">Waktu Bermain</td>
                    <td>
                        {{ \Carbon\Carbon::parse($booking->room->waktu)->format('d F Y H:i') }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Tanggal Booking</td>
                    <td>
                        {{ $booking->created_at->format('d F Y H:i') }}
                    </td>
                </tr>

            </table>

        </div>

        <div class="print-btn">

            <button onclick="printPage()">
                Cetak Bukti
            </button>

        </div>

        <div class="footer">

            <p>
                AyoGerak © {{ date('Y') }}
            </p>

        </div>

    </div>

</body>
</html>
