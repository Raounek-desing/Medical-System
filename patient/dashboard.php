<?php
// يجب أن يكون session_start في أول سطر تماماً

include '../includes/db.php';

// التأكد من تسجيل الدخول
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'patient') {
    header("Location: ../login.php");
    exit();
}

$patient_id = $_SESSION['user_id'];
$patient_name = isset($_SESSION['full_name']) ? $_SESSION['full_name'] : 'Patient';

// جلب المواعيد
$query = "SELECT appointments.*, users.full_name AS doctor_name 
          FROM appointments 
          JOIN users ON appointments.doctor_id = users.id 
          WHERE appointments.patient_id = '$patient_id' 
          ORDER BY app_date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Clinic | Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
        @media print {
            body * { visibility: hidden; }
            #printable-area, #printable-area * { visibility: visible; }
            #printable-area { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="antialiased text-slate-800">

    <nav class="bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center sticky top-0 z-50 no-print">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                <i class="bi bi-hospital text-xl"></i>
            </div>
            <span class="text-xl font-bold tracking-tight">HEALTH<span class="text-blue-600">CLINIC</span></span>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block">
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Patient Access</p>
                <p class="text-sm font-bold"><?php echo $patient_name; ?></p>
            </div>
            <a href="../logout.php" class="bg-red-50 text-red-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-100 transition">Logout</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-6 mt-4 no-print">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-slate-900">My Dashboard</h1>
                <p class="text-slate-500">Manage your medical journey and prescriptions.</p>
            </div>
            <a href="book_appointment.php" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold shadow-xl shadow-blue-100 hover:bg-blue-700 transition flex items-center gap-2">
                <i class="bi bi-calendar-plus"></i> Book New Appointment
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-50 flex justify-between items-center">
                        <h2 class="font-bold flex items-center gap-2"><i class="bi bi-clock-history text-blue-500"></i> Recent Appointments</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50/50 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                                <tr>
                                    <th class="px-6 py-4">Doctor</th>
                                    <th class="px-6 py-4">Date & Time</th>
                                    <th class="px-6 py-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                <?php if(mysqli_num_rows($result) > 0): ?>
                                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr class="hover:bg-slate-50/50 transition">
                                        <td class="px-6 py-4 font-bold text-slate-700">Dr. <?php echo $row['doctor_name']; ?></td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-semibold"><?php echo date('M d, Y', strtotime($row['app_date'])); ?></div>
                                            <div class="text-xs text-slate-400"><?php echo $row['app_time']; ?></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase <?php echo $row['status'] == 'confirmed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700'; ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="3" class="px-6 py-10 text-center text-slate-400 italic text-sm">No appointments found.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <h2 class="text-xl font-bold text-slate-900 mt-12 flex items-center gap-2 italic">
                    <i class="bi bi-file-earmark-medical text-blue-600"></i> Medical Reports & Prescriptions
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php
                    $consult_query = "SELECT consultations.*, users.full_name AS doc_name, appointments.app_date 
                                     FROM consultations 
                                     JOIN appointments ON consultations.appointment_id = appointments.id 
                                     JOIN users ON appointments.doctor_id = users.id 
                                     WHERE appointments.patient_id = '$patient_id'
                                     ORDER BY appointments.app_date DESC";
                    $consult_result = mysqli_query($conn, $consult_query);

                    if(mysqli_num_rows($consult_result) > 0):
                        while($con = mysqli_fetch_assoc($consult_result)): ?>
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition group">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="font-bold text-slate-900">Dr. <?php echo $con['doc_name']; ?></h3>
                                    <p class="text-xs text-blue-500 font-bold uppercase"><?php echo date('M d, Y', strtotime($con['app_date'])); ?></p>
                                </div>
                                <button onclick="printRx('<?php echo $con['doc_name']; ?>', '<?php echo date('d/m/Y', strtotime($con['app_date'])); ?>', '<?php echo addslashes($con['diagnosis']); ?>', '<?php echo addslashes($con['prescription']); ?>')" 
                                        class="w-10 h-10 bg-slate-100 text-slate-400 rounded-xl flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm">
                                    <i class="bi bi-printer"></i>
                                </button>
                            </div>
                            <div class="space-y-4">
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                    <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Diagnosis</p>
                                    <p class="text-xs text-slate-600 italic"><?php echo $con['diagnosis']; ?></p>
                                </div>
                                <div class="bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                                    <p class="text-[9px] font-bold text-blue-400 uppercase tracking-widest mb-1">Prescription</p>
                                    <p class="text-sm text-blue-900 font-bold leading-relaxed"><?php echo $con['prescription']; ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endwhile;
                    else: ?>
                        <div class="col-span-full p-10 text-center bg-white rounded-3xl border border-dashed border-slate-200 text-slate-400">
                            No medical reports available yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm text-center sticky top-28">
                    <div class="w-20 h-20 bg-gradient-to-tr from-blue-600 to-sky-400 rounded-3xl mx-auto flex items-center justify-center text-white text-3xl font-bold shadow-lg mb-4">
                        <?php echo strtoupper(substr($patient_name, 0, 1)); ?>
                    </div>
                    <h3 class="font-bold text-lg"><?php echo $patient_name; ?></h3>
                    <p class="text-xs text-slate-400 font-bold uppercase tracking-widest mt-1">Patient #<?php echo $patient_id; ?></p>
                    
                    <div class="mt-8 pt-6 border-t border-slate-50 space-y-4 text-left">
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase">Blood Type</span>
                            <span class="font-bold text-red-500">O+ (Default)</span>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <span class="text-slate-400 font-bold uppercase">Account Status</span>
                            <span class="font-bold text-green-500">Verified</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="printable-area" class="hidden p-10">
        <div style="display:flex; justify-content:space-between; border-bottom:2px solid #000; padding-bottom:20px; margin-bottom:30px;">
            <div>
                <h1 style="font-size:24px; font-weight:bold; color:#1e40af;">HEALTH CLINIC</h1>
                <p id="pr-doc" style="font-size:18px; font-weight:bold; margin-top:5px;"></p>
                <p style="font-size:12px; color:#666;">Specialist Medical Center | Algiers, Algeria</p>
            </div>
            <div style="text-align:right;">
                <h2 style="font-size:22px; font-weight:bold; color:#ddd;">ORDONNANCE</h2>
                <p id="pr-date" style="font-size:14px; font-weight:bold;"></p>
            </div>
        </div>
        <div style="margin-bottom:40px;">
            <p><strong>Patient Name:</strong> <span style="text-transform:uppercase;"><?php echo $patient_name; ?></span></p>
            <p><strong>Diagnosis:</strong> <span id="pr-diag" style="font-style:italic;"></span></p>
        </div>
        <div style="min-height:350px;">
            <p style="font-size:40px; font-family:serif; font-weight:bold; color:#1e40af; margin-bottom:20px;">R/</p>
            <div id="pr-pres" style="font-size:18px; font-weight:bold; padding-left:30px; line-height:2; text-decoration:underline;"></div>
        </div>
        <div style="margin-top:50px; text-align:right;">
            <p style="font-weight:bold; margin-bottom:60px;">Signature & Stamp</p>
            <div style="border-bottom:1px dotted #000; width:200px; display:inline-block;"></div>
        </div>
    </div>

    <script>
        function printRx(doc, date, diag, pres) {
            document.getElementById('pr-doc').innerText = 'Dr. ' + doc;
            document.getElementById('pr-date').innerText = 'Date: ' + date;
            document.getElementById('pr-diag').innerText = diag;
            document.getElementById('pr-pres').innerText = pres;
            window.print();
        }
    </script>
</body>
</html>