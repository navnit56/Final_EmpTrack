<?php
session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../Module/connection.php';

$selectedDate = isset($_GET['date']) ? $_GET['date'] : null;

if (!isset($_SESSION['admin_id'])) {
    header("Location: aLogin.php");
    exit();
}

$admin_id = $_SESSION["admin_id"];


/* =========================
   FETCH ADMIN NAME
========================= */

$queryAdmin = "SELECT full_name FROM emp_table WHERE id = '$admin_id'";

$resultAdmin = mysqli_query($conn, $queryAdmin);

if ($row = mysqli_fetch_assoc($resultAdmin)) {
    $_SESSION['aName'] = $row['full_name'];
}


/* =========================
   DELETE RECORD
========================= */

if (isset($_POST['delete_btn'])) {

    $del_id = $_POST['del_id'];
    $del_date = $_POST['del_date'];

    $stmt = $conn->prepare(
        "DELETE FROM attendance 
         WHERE id = ? 
         AND attendance_date = ?"
    );

    $stmt->bind_param("is", $del_id, $del_date);

    if ($stmt->execute()) {

        header("Location: adashboard.php");
        exit();

    } else {

        echo "Error deleting record: " . $stmt->error;

    }

    $stmt->close();
}


/* =========================
   SEARCH / FILTER QUERY
========================= */

if (isset($_POST['search']) && !empty($_POST['search'])) {

    $searchTerm = mysqli_real_escape_string($conn, $_POST['search']);

    $query = "SELECT 
                a.id,
                e.full_name,
                e.emp_id,
                a.attendance_date,
                a.punch_in,
                a.punch_out,
                a.status
              FROM attendance a
              JOIN emp_table e 
              ON a.employee_id = e.id
              WHERE (
                    e.full_name LIKE '%$searchTerm%'
                    OR e.emp_id LIKE '%$searchTerm%'
              )";

} else if ($selectedDate) {

    $query = "SELECT
                a.id,
                e.full_name,
                e.emp_id,
                a.attendance_date,
                a.punch_in,
                a.punch_out,
                a.status
              FROM attendance a
              JOIN emp_table e
              ON a.employee_id = e.id
              WHERE a.attendance_date = '$selectedDate'";

} else {

    $query = "SELECT
                a.id,
                e.full_name,
                e.emp_id,
                a.attendance_date,
                a.punch_in,
                a.punch_out,
                a.status
              FROM attendance a
              JOIN emp_table e
              ON a.employee_id = e.id
              WHERE a.attendance_date = CURRENT_DATE()";
}

$tableDynamic = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Admin Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

</head>

<body class="bg-slate-100">

    <div class="main">

        <!-- NAVBAR -->

        <div class="navbar flex items-center justify-between bg-[#007bff] px-8 py-4 shadow-lg text-white">

            <div class="nav-start px-4 py-1.5 rounded-lg text-[#007bff] font-bold text-xl bg-white shadow-sm">
                Admin Dashboard
            </div>

            <div class="nav-end flex items-center gap-6">

                <div class="username font-medium">
                    Hello,
                    <span class="font-bold">
                        <?php echo $_SESSION['aName']; ?>
                    </span>
                </div>

                <form action="aLogout.php" method="POST">

                    <button class="bg-white/20 hover:bg-white/30 transition-colors px-4 py-1.5 rounded-md text-sm font-semibold border border-white/30">
                        Log Out
                    </button>

                </form>

            </div>

        </div>


        <!-- HERO SECTION -->

        <div class="main hero-main max-w-6xl w-full mx-auto p-8">

            <div class="greetings mb-8">

                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900">
                    Welcome back,
                    <?php echo $_SESSION['aName']; ?>!
                </h2>

                <p class="text-slate-500 mt-1">
                    Here is Employee attendance overview for today.
                </p>

            </div>

            <form action="employee_details.php" method="GET">

                <button type="submit"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-xs font-semibold">

                    See Employee Details

                </button>

            </form>

        </div>


        <!-- ATTENDANCE TABLE -->

        <div class="attendanceRec bg-white rounded-3xl shadow-sm border border-slate-200 p-8 mt-8 max-w-6xl mx-auto">

            <div class="flex items-center justify-between mb-6 flex-wrap gap-4">

                <!-- TITLE -->

                <div>

                    <h2 class="text-3xl font-extrabold text-slate-800">
                        Attendance Records
                    </h2>

                    <p class="text-slate-500 mt-1 text-sm">
                        Manage and monitor employee attendance activity.
                    </p>

                </div>


                <!-- SEARCH -->

                <div class="input bg-slate-50 border border-slate-200 rounded-lg px-4 py-2">

                    <form action="" method="POST" class="flex items-center gap-4">

                        <div class="search flex items-center gap-2">

                            <label for="search">Search:</label>

                            <input
                                type="text"
                                id="search"
                                name="search"
                                placeholder="Search employees..."
                                class="border border-slate-300 rounded-md px-3 py-1 bg-white text-sm text-slate-800 font-medium">

                        </div>

                        <button
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-xs font-semibold">

                            Search

                        </button>

                    </form>

                </div>


                <!-- DATE FILTER -->

                <div class="filter rounded-lg shadow-sm border border-slate-200 px-4 py-2 flex items-center gap-3 bg-[#007bff] text-white font-medium">

                    <form action="" method="GET">

                        <label for="start">Select date:</label>

                        <input
                            type="date"
                            name="date"
                            value="<?php echo isset($_GET['date']) ? $_GET['date'] : ''; ?>"
                            onchange="this.form.submit()"
                            class="border border-slate-300 rounded-md px-3 py-1 bg-white text-sm text-slate-800 font-medium">

                    </form>

                </div>

            </div>


            <!-- TABLE -->

            <div class="overflow-x-auto rounded-2xl border border-slate-100">

                <table class="min-w-full text-sm text-left">

                    <thead class="bg-slate-100 text-slate-600 uppercase text-xs tracking-wider">

                        <tr>

                            <th class="py-4 px-6 font-bold">Employee</th>

                            <th class="py-4 px-6 font-bold">Date</th>

                            <th class="py-4 px-6 font-bold">Punch In</th>

                            <th class="py-4 px-6 font-bold">Punch Out</th>

                            <th class="py-4 px-6 font-bold">Status</th>

                            <th class="py-4 px-6 text-center font-bold">Actions</th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        <?php while ($user = mysqli_fetch_assoc($tableDynamic)): ?>

                            <tr class="hover:bg-slate-50 transition-all duration-200">

                                <td class="py-5 px-6">

                                    <div>

                                        <h4 class="font-semibold text-slate-800">
                                            <?php echo $user['full_name']; ?>
                                        </h4>

                                        <p class="text-xs text-slate-400 mt-1">
                                            <?php echo $user['emp_id']; ?>
                                        </p>

                                    </div>

                                </td>

                                <td class="py-5 px-6 text-slate-600">
                                    <?php echo $user['attendance_date']; ?>
                                </td>

                                <td class="py-5 px-6 font-medium text-slate-700">
                                    <?php echo $user['punch_in']; ?>
                                </td>

                                <td class="py-5 px-6 font-medium text-slate-700">
                                    <?php echo $user['punch_out']; ?>
                                </td>

                                <td class="py-5 px-6">

                                    <span class="inline-flex w-fit px-3 py-1 rounded-full text-xs font-bold
                                    
                                    <?= $user['status'] == 'Present'
                                        ? 'bg-green-100 text-green-700'
                                        : ($user['status'] == 'Absent'
                                            ? 'bg-red-100 text-red-700'
                                            : 'bg-yellow-100 text-yellow-700') ?>">

                                        <?php echo $user['status']; ?>

                                    </span>

                                </td>

                                <td class="py-5 px-6">

                                    <div class="flex justify-center gap-3">

                                        <!-- DELETE -->

                                        <form action="" method="POST">

                                            <input
                                                type="hidden"
                                                name="del_id"
                                                value="<?php echo $user['id']; ?>">

                                            <input
                                                type="hidden"
                                                name="del_date"
                                                value="<?php echo $user['attendance_date']; ?>">

                                            <button
                                                name="delete_btn"
                                                type="submit"
                                                class="bg-red-500 hover:bg-red-600 transition-all text-white px-4 py-2 rounded-lg text-xs font-semibold">

                                                Delete

                                            </button>

                                        </form>


                                        <!-- EDIT -->

                                        <form action="edit_employee.php?id=<?php echo $user['id']; ?>" method="POST">

                                            <button
                                                name="edit_btn"
                                                type="submit"
                                                class="bg-yellow-500 hover:bg-yellow-600 transition-all text-white px-4 py-2 rounded-lg text-xs font-semibold">

                                                Edit

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</body>

</html>