<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admission Inquiries List</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            margin: 20px;
            font-size: 13px;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4ade80;
            padding-bottom: 15px;
        }
        .school-name {
            font-size: 22px;
            font-weight: bold;
            color: #16a34a;
            margin: 0 0 5px 0;
        }
        .doc-title {
            font-size: 16px;
            font-weight: bold;
            color: #4b5563;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .meta-info {
            text-align: right;
            font-size: 11px;
            color: #6b7280;
            margin-bottom: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #f3f4f6;
            color: #374151;
            font-weight: bold;
            text-align: left;
            padding: 10px;
            font-size: 11px;
            text-transform: uppercase;
            border-bottom: 2px solid #e5e7eb;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            vertical-align: top;
        }
        .sno {
            width: 5%;
        }
        .student-name {
            font-weight: bold;
            color: #111827;
        }
        .program-badge {
            display: inline-block;
            padding: 2px 6px;
            background-color: #e0f2fe;
            color: #0369a1;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        .status-badge {
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
        }
        .status-selected {
            color: #16a34a;
        }
        .status-rejected {
            color: #dc2626;
        }
        .status-pending {
            color: #6b7280;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 15px;
        }
        .summary {
            font-size: 14px;
            font-weight: bold;
            color: #374151;
            text-align: right;
            margin-top: 15px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="school-name">{{ $siteSettings->school_name ?? 'Graceheart Preschool' }}</h1>
        <h2 class="doc-title">Admission Inquiries List</h2>
    </div>

    <div class="meta-info">
        Date Generated: {{ now()->format('M d, Y h:i A') }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="sno">#</th>
                <th>Student Details</th>
                <th>Parent Details</th>
                <th>Program & AY</th>
                <th>Admission Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $student)
                <tr>
                    <td class="sno">{{ $index + 1 }}</td>
                    <td>
                        <div class="student-name">{{ $student->child_name }}</div>
                        <div style="font-size: 11px; color: #6b7280; margin-top: 2px;">
                            DOB: {{ $student->child_dob->format('M d, Y') }}
                        </div>
                    </td>
                    <td>
                        <div style="font-weight: 500;">{{ $student->parent_name }}</div>
                        <div style="font-size: 11px; color: #6b7280; margin-top: 2px;">
                            Phone: {{ $student->phone }}<br>
                            Email: {{ $student->email }}
                        </div>
                    </td>
                    <td>
                        <span class="program-badge">{{ $student->program_interested }}</span>
                        @if($student->academic_year)
                            <div style="font-size: 11px; color: #4b5563; margin-top: 4px; font-weight: bold;">
                                AY: {{ $student->academic_year }}
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($student->is_selected)
                            <span class="status-badge status-selected">Selected</span>
                        @elseif($student->is_rejected)
                            <span class="status-badge status-rejected">Rejected</span>
                        @else
                            <span class="status-badge status-pending">Pending</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #6b7280;">
                        No inquiries found matching the selected criteria.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($students->isNotEmpty())
        <div class="summary">
            Total Inquiries: {{ $students->count() }}
        </div>
    @endif

    <div class="footer">
        © {{ date('Y') }} {{ $siteSettings->school_name ?? 'Graceheart Preschool' }}. All rights reserved.
    </div>

</body>
</html>
