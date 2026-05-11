<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../Module/connection.php';



if (!isset($_SESSION['user_id'])) {
    header("Location: Login.php");
    exit();
}

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $password = $_POST["password"];
    $profile_img = $_SESSION['profile_img'] ?? '';


    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../upload/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = time() . '_' . basename($_FILES['photo']['name']); 
        $destPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $destPath)) {
            $profile_img = $fileName; 
        }
    }


   $query = "UPDATE emp_table SET 
          full_name='$name', 
          email='$email', 
          mobile='$mobile', 
          profile_img='$profile_img'";

if (!empty($password)) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query .= ", password='$hashedPassword'";
}

$query .= " WHERE id='" . $_SESSION['user_id'] . "'";

// echo "<pre>";
// echo $query;
// echo "</pre>";

// echo "USER ID = " . $_SESSION['user_id'];

// exit();

if (mysqli_query($conn, $query)) {
    $_SESSION['username'] = $name; 
    $_SESSION['email'] = $email;
    $_SESSION['mobile'] = $mobile;
    $_SESSION['profile_img'] = $profile_img; 
    
    header("Location: Details.php");
    exit();
} else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>Edit Profile</title>
</head>

<body class="bg-slate-100">

    <!-- Navbar -->
    <div class="flex items-center justify-between bg-blue-500 px-8 py-4 shadow-lg text-white">

        <div class="px-4 py-2 rounded-lg bg-white text-blue-500 font-bold text-xl">
            Dashboard
        </div>

        <div class="flex items-center gap-6">

            <div class="font-medium">
                Hello,
                <span class="font-bold">
                    <?php echo $_SESSION['username'] ?? 'User'; ?>
                </span>
            </div>

            <a href="Logout.php"
                class="bg-white/20 hover:bg-white/30 transition px-4 py-2 rounded-md text-sm font-semibold border border-white/30">
                Log Out
            </a>

        </div>
    </div>

    <!-- Main -->
    <div class="max-w-5xl mx-auto p-8">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800">
                Edit Profile
            </h1>

            <p class="text-slate-500 mt-1">
                Update your personal information
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden">

            <!-- Header -->
            <div class="bg-slate-50 border-b border-slate-200 p-6 flex items-center gap-6">

                <img src="<?php echo (!empty($_SESSION['profile_img']))
                                ? '../upload/' . $_SESSION['profile_img']
                                : 'https://via.placeholder.com/150'; ?>"
                    alt="Profile Photo"
                    class="w-24 h-24 rounded-full object-cover border-4 border-blue-500">

                <div>
                    <h2 class="text-2xl font-bold text-slate-800">
                        <?php echo $_SESSION['username'] ?? 'User'; ?>
                    </h2>

                    <p class="text-slate-500">
                        <?php echo $_SESSION['role'] ?? 'Employee'; ?>
                    </p>
                </div>

            </div>

           
            <form action="" method="POST" enctype="multipart/form-data">

                <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">

                
                    <div class="flex flex-col gap-2">

                        <label class="text-sm font-semibold text-slate-600">
                            Full Name
                        </label>

                        <input type="text"
                            name="name"
                            value="<?php echo $_SESSION['username'] ?? ''; ?>"
                            required
                            class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>

                   
                    <div class="flex flex-col gap-2">

                        <label class="text-sm font-semibold text-slate-600">
                            Email Address
                        </label>

                        <input type="email"
                            name="email"
                            value="<?php echo $_SESSION['email'] ?? ''; ?>"
                            required
                            class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>

                   
                    <div class="flex flex-col gap-2">

                        <label class="text-sm font-semibold text-slate-600">
                            Mobile Number
                        </label>

                        <input type="text"
                            name="mobile"
                            value="<?php echo $_SESSION['mobile'] ?? ''; ?>"
                            required
                            class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>

                    
                    <div class="flex flex-col gap-2">

                        <label class="text-sm font-semibold text-slate-600">
                            New Password
                        </label>

                        <input type="password"
                            name="password"
                            placeholder="Leave blank to keep old password"
                            class="border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>

                   
                    <div class="md:col-span-2 flex flex-col gap-2">

                        <label class="text-sm font-semibold text-slate-600">
                            Profile Image
                        </label>

                        <input type="file"
                            name="photo"
                            accept="image/*"
                            class="border border-slate-300 rounded-xl px-4 py-3 bg-white file:mr-4 file:py-2 file:px-4 file:border-0 file:bg-blue-500 file:text-white file:rounded-lg hover:file:bg-blue-600">

                    </div>

                </div>

               
                <div class="bg-slate-50 border-t border-slate-200 px-8 py-5 flex justify-end gap-4">

                    <a href="Details.php"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-100 transition">
                        Cancel
                    </a>

                    <button type="submit"
                        name="update"
                        class="px-6 py-2.5 rounded-xl bg-blue-500 hover:bg-blue-600 text-white font-semibold shadow-md transition">

                        Save Changes

                    </button>

                </div>

            </form>

        </div>

    </div>

</body>

</html>