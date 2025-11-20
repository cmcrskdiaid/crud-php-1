<?php
include 'config.php';
$result = $conn->query("SELECT * FROM employees");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee CRUD</title>
    style.css
</head>
<body>
<h2>Add Employee</h2>
<form method="POST" action="text" name="nom" placeholder="Nom" required>
    <input type="text" name="prenom" placeholder="Prenom" required>
    <input type="number" name="age" placeholder="Age" required>
    <input type="text" name="poste" placeholder="Poste" required>
    <input type="text" name="departement" placeholder="Departement" required>
    <input type="email" name="email" placeholder="Email" required>
    <button type="submit">Add</button>
</form>

<h2>Employees List</h2>
<table>
    <tr>
        <th>ID</th><th>Nom</th><th>Prenom</th><th>Age</th><th>Poste</th><th>Departement</th><th>Email</th><th>Actions</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        update.php
            <td><?= $row['id'] ?></td>
            <td><input type="text" name="nom" value="<?= $row['nom'] ?>"></td>
            <td><input type="text" name="prenom" value="<?= $row['prenom'] ?>"></td>
            <td><input type="number" name="age" value="<?= $row['age'] ?>"></td>
            <td><input type="text" name="poste" value="<?= $row['poste'] ?>"></td>
            <td><input type="text" name="departement" value="<?= $row['departement'] ?>"></td>
            <td><input type="email" name="email" value="<?= $row['email'] ?>"></td>
            <td>
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <button type="submit">Update</button>
                delete.php?id=<?= $row[" onclick="return confirm('Delete this employee?')">Delete</a>
            </td>
        </form>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>