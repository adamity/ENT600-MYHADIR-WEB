<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QR cards | MyHadir</title>
    @if ($logo)
        <link rel="icon" href="{{ $logo }}">
    @endif
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600">
    @vite(['resources/css/app.css'])
    <style>
        @page { size: A4 landscape; margin: 10mm; }
    </style>
</head>
<body class="min-h-screen bg-base-200 p-6 print:min-h-0 print:bg-white print:p-0">
    <div class="mb-6 flex flex-wrap items-center gap-3 print:hidden">
        <button type="button" onclick="window.print()" class="btn btn-primary">Print</button>
        <a href="{{ $back }}" class="btn">Back</a>
        <p class="text-sm text-base-content/70">
            Print at actual size (100%), cut along the solid line and fold along the dotted line.
        </p>
    </div>

    <div class="flex flex-wrap gap-[6mm]">
        @forelse ($cards as $card)
            <div class="flex break-inside-avoid border border-base-content bg-base-100">
                <div class="flex h-[85.6mm] w-[54mm] flex-col border-r border-dashed border-base-content/50">
                    <div class="flex items-center gap-[2mm] border-b border-base-content px-[4mm] py-[3mm]">
                        @if ($logo)
                            <img src="{{ $logo }}" alt="" class="size-[8mm] shrink-0 object-contain rounded-lg">
                        @endif
                        <div class="min-w-0">
                            <p class="text-[6.5pt] uppercase tracking-wide">{{ $school }}</p>
                            <p class="text-[9pt] font-semibold">Student card</p>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col items-center justify-center gap-[2mm] px-[3mm] text-center">
                        <img src="{{ $card['student']->qrImage() }}" alt="QR code" class="size-[34mm]">
                        <div>
                            <p class="text-[9pt] font-semibold leading-tight">{{ $card['student']->name }}</p>
                            <p class="text-[7.5pt]">{{ $card['class'] }}</p>
                            <p class="text-[7.5pt]">No. {{ $card['student']->student_no }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex h-[85.6mm] w-[54mm] flex-col">
                    <div class="flex items-center gap-[2mm] border-b border-base-content px-[4mm] py-[3mm]">
                        @if ($logo)
                            <img src="{{ $logo }}" alt="" class="size-[8mm] shrink-0 object-contain rounded-lg">
                        @endif
                        <div class="min-w-0">
                            <p class="text-[6.5pt] uppercase tracking-wide">{{ $school }}</p>
                            <p class="text-[9pt] font-semibold">How to use</p>
                        </div>
                    </div>
                    <ol class="list-decimal space-y-[2mm] py-[3mm] ps-[8mm] pe-[4mm] text-[7.5pt] leading-snug">
                        <li>Show this card to the teacher at the class door.</li>
                        <li>The teacher scans the QR with the MyHadir app.</li>
                        <li>Parents see the arrival time in the app.</li>
                    </ol>
                    <div class="mt-auto space-y-[1.5mm] px-[4mm] pb-[3mm] text-[6.5pt] text-base-content/70">
                        <p>The QR holds a random code, not personal data.</p>
                        <p>Lost card? Report to the school office for a new one. The old QR stops working.</p>
                    </div>
                </div>
            </div>
        @empty
            <p>No pupils in this class yet.</p>
        @endforelse
    </div>
</body>
</html>
