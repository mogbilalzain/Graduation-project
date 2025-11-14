<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>تقرير {{ ucfirst($reportType) }} - {{ config('app.name') }}</title>
    <style>
        @page {
            margin: 2cm;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            direction: rtl;
            text-align: right;
            color: #333;
            unicode-bidi: embed;
        }
        
        .header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 3px solid #3b82f6;
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #1e40af;
            font-size: 28px;
            margin: 0;
        }
        
        .header p {
            color: #6b7280;
            font-size: 14px;
            margin: 10px 0 0 0;
        }
        
        .report-section {
            margin-bottom: 30px;
        }
        
        .report-title {
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            color: white;
            padding: 10px 15px;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .stat-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        
        .stat-row {
            display: table-row;
        }
        
        .stat-cell {
            display: table-cell;
            padding: 12px;
            border: 1px solid #e5e7eb;
            width: 50%;
        }
        
        .stat-label {
            color: #6b7280;
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .stat-value {
            color: #1f2937;
            font-size: 24px;
            font-weight: bold;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .data-table th {
            background: #f3f4f6;
            padding: 10px;
            text-align: right;
            font-weight: bold;
            border: 1px solid #d1d5db;
        }
        
        .data-table td {
            padding: 8px;
            border: 1px solid #e5e7eb;
        }
        
        .data-table tr:nth-child(even) {
            background: #f9fafb;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }
        
        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }
        
        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>تقرير {{ ucfirst($reportType) }}</p>
        <p>تاريخ الإنشاء: {{ $generatedAt->format('Y-m-d H:i:s') }}</p>
    </div>

    @if($reportType === 'admissions')
        <div class="report-section">
            <div class="report-title">تقرير القبول - {{ $reportData['year'] }}</div>
            
            <div class="stat-grid">
                <div class="stat-row">
                    <div class="stat-cell">
                        <div class="stat-label">إجمالي الطلبات</div>
                        <div class="stat-value">{{ number_format($reportData['total_applications']) }}</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-label">معدل القبول</div>
                        <div class="stat-value">{{ $reportData['acceptance_rate'] }}%</div>
                    </div>
                </div>
            </div>

            <h3>الطلبات حسب الحالة</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>الحالة</th>
                        <th>العدد</th>
                        <th>النسبة المئوية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['by_status'] as $status => $count)
                    <tr>
                        <td>{{ ucfirst($status) }}</td>
                        <td>{{ number_format($count) }}</td>
                        <td>{{ $reportData['total_applications'] > 0 ? number_format(($count / $reportData['total_applications']) * 100, 1) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h3 style="margin-top: 30px;">الطلبات حسب البرنامج</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>البرنامج</th>
                        <th>عدد الطلبات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['by_program'] as $item)
                    <tr>
                        <td>{{ $item['program'] }}</td>
                        <td>{{ number_format($item['count']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @elseif($reportType === 'enrollment')
        <div class="report-section">
            <div class="report-title">تقرير التسجيل</div>
            
            <div class="stat-grid">
                <div class="stat-row">
                    <div class="stat-cell">
                        <div class="stat-label">إجمالي الطلاب</div>
                        <div class="stat-value">{{ number_format($reportData['total_students']) }}</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-label">الطلاب الجدد</div>
                        <div class="stat-value">{{ number_format($reportData['new_students']) }}</div>
                    </div>
                </div>
            </div>

            <h3>الطلاب حسب البرنامج</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>البرنامج</th>
                        <th>عدد الطلاب</th>
                        <th>النسبة المئوية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['by_program'] as $item)
                    <tr>
                        <td>{{ $item['program'] }}</td>
                        <td>{{ number_format($item['count']) }}</td>
                        <td>{{ $reportData['total_students'] > 0 ? number_format(($item['count'] / $reportData['total_students']) * 100, 1) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <h3 style="margin-top: 30px;">الطلاب حسب الحالة</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>الحالة</th>
                        <th>العدد</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['by_status'] as $status => $count)
                    <tr>
                        <td>{{ ucfirst($status) }}</td>
                        <td>{{ number_format($count) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @elseif($reportType === 'performance')
        <div class="report-section">
            <div class="report-title">تقرير الأداء الأكاديمي</div>
            
            <div class="stat-grid">
                <div class="stat-row">
                    <div class="stat-cell">
                        <div class="stat-label">المعدل العام (GPA)</div>
                        <div class="stat-value">{{ $reportData['average_gpa'] }}</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-label">إجمالي التسجيلات</div>
                        <div class="stat-value">{{ number_format($reportData['total_enrollments']) }}</div>
                    </div>
                </div>
                <div class="stat-row">
                    <div class="stat-cell">
                        <div class="stat-label">نسبة النجاح</div>
                        <div class="stat-value" style="color: #059669;">{{ $reportData['pass_rate'] }}%</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-label">نسبة الرسوب</div>
                        <div class="stat-value" style="color: #dc2626;">{{ $reportData['fail_rate'] }}%</div>
                    </div>
                </div>
            </div>

            <h3>توزيع التقديرات</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>التقدير</th>
                        <th>العدد</th>
                        <th>النسبة المئوية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['grade_distribution'] as $grade => $count)
                    <tr>
                        <td><strong>{{ $grade }}</strong></td>
                        <td>{{ number_format($count) }}</td>
                        <td>{{ $reportData['total_enrollments'] > 0 ? number_format(($count / $reportData['total_enrollments']) * 100, 1) : 0 }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @elseif($reportType === 'utilization')
        <div class="report-section">
            <div class="report-title">تقرير استغلال المقررات</div>
            
            <div class="stat-grid">
                <div class="stat-row">
                    <div class="stat-cell">
                        <div class="stat-label">إجمالي الأقسام</div>
                        <div class="stat-value">{{ number_format($reportData['total_sections']) }}</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-label">متوسط الاستغلال</div>
                        <div class="stat-value">{{ $reportData['average_capacity_utilization'] }}%</div>
                    </div>
                </div>
                <div class="stat-row">
                    <div class="stat-cell">
                        <div class="stat-label">أقسام ممتلئة</div>
                        <div class="stat-value">{{ number_format($reportData['full_sections']) }}</div>
                    </div>
                    <div class="stat-cell">
                        <div class="stat-label">أقسام ضعيفة الاستغلال</div>
                        <div class="stat-value">{{ number_format($reportData['underutilized_sections']) }}</div>
                    </div>
                </div>
            </div>

            <h3>تفاصيل الأقسام</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>رمز المقرر</th>
                        <th>اسم المقرر</th>
                        <th>القسم</th>
                        <th>السعة</th>
                        <th>المسجلين</th>
                        <th>نسبة الاستغلال</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportData['sections'] as $section)
                    <tr>
                        <td><strong>{{ $section['course_code'] }}</strong></td>
                        <td>{{ $section['course_name'] }}</td>
                        <td>{{ $section['section'] }}</td>
                        <td>{{ $section['capacity'] }}</td>
                        <td>{{ $section['enrolled'] }}</td>
                        <td>
                            @if($section['utilization'] >= 100)
                                <span class="badge badge-danger">{{ $section['utilization'] }}%</span>
                            @elseif($section['utilization'] >= 80)
                                <span class="badge badge-warning">{{ $section['utilization'] }}%</span>
                            @else
                                <span class="badge badge-success">{{ $section['utilization'] }}%</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="footer">
        <p>تم إنشاء هذا التقرير بواسطة {{ config('app.name') }}</p>
        <p>{{ $generatedAt->format('Y-m-d H:i:s') }}</p>
    </div>
</body>
</html>

