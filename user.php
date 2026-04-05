<?php
// <-- CORRECCIÓN 1: Asegurarnos de que la sesión inicie
// (Si no está ya en header.php, ponlo aquí)
session_start(); 

include ('includes/header.php');

// <-- CORRECCIÓN 2: ¡Verificar que el usuario esté logueado!
// Si no, ¿a quién vamos a editar?
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== TRUE) {
    // Si no está logueado, lo mandamos al index.
    header('Location: index.php'); 
    exit;
}

$table_name = 'user';
$page = 'user.php';

// <-- CORRECCIÓN 3: Obtener el nombre del USUARIO LOGUEADO
// Sacamos el nombre que guardamos en la sesión durante el login
$loggedInUsername = $_SESSION['name'];

// <-- CORRECCIÓN 4: Seleccionar SÓLO los datos del usuario logueado
$res = $db->select($table_name, '*', 'username = :username', '', [':username' => $loggedInUsername]);

// Verificación rápida para asegurarnos de que el usuario existe
if (!$res) {
    echo "Error fatal: No se pudieron encontrar los datos del usuario logueado.";
    include ('includes/footer.php');
    exit; // No continuar si el usuario de la sesión no existe en la DB
}


if(isset($_POST['submit'])){
    unset($_POST['submit']);
    $updateData = $_POST;
    
    // <-- CORRECIÓN 5: Actualizar SÓLO al usuario logueado
    $db->update($table_name, $updateData, 'username = :username',[':username' => $loggedInUsername]);
    
    // Actualizamos la sesión en caso de que el 'username' haya cambiado
    session_regenerate_id();
    $_SESSION['loggedin'] = true;
    $_SESSION['name'] = $_POST['username']; // Guardamos el nuevo nombre
    
    echo "<script>window.location.href='".$page."?status=1'</script>";
}

?>

<div class="col-md-6 mx-auto">
            <div class="card-body">
                <form  method="post">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" value="<?=$res[0]['username'] ?>">
                    <label class="form-label">Password</label>
                    <input type="text" class="form-control" name="password" value="<?=$res[0]['password'] ?>">
                    </form>
            </div>
        </div>

<?php include ('includes/footer.php'); ?>