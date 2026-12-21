<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เวิร์คช็อป</title>
    <link rel="stylesheet" href="css/mycss.css">
    <style>
        <style>
    /* สีพื้นหลังทั้งหน้า */
     body {
        background-color: lightblue;
        font-family: Tahoma;
    }

    /* หัวข้อ */
    h1 {
        color: rgb(0, 127, 237);
        text-align: center;
    }

    /* ตาราง */
    table {
        background-color: white;
        margin: auto;
        padding: 20px;
        border: 3px solid rgb(0, 127, 237);
    }

    /* ช่องกรอก */
    input, textarea, select {
        padding: 5px;
        margin: 3px;
    }

    /* ปุ่ม Submit */
    input[type="submit"] {
        background-color: green;
        color: white;
    }

    /* ปุ่ม Reset */
    input[type="reset"] {
        background-color: red;
        color: white;
    }
</style>
    </style>
</head>
<body>
    <form action="#" method="get">
        <table>
            <thead>
                <tr>
                    <th colspan="2"><h1>Workshop#HTML</h1></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>ชื่อ</td>
                    <td><input type="text" name="name"></td>
                </tr>
                <tr>
                    <td>สกุล</td>
                    <td><input type="text" name="lname"></td>
                </tr>
                <tr>
                    <td>วัน/เดือน/ปี</td>
                    <td><input type="date" name="birthdate"></td>
                </tr>
                <tr>
                    <td>อายุ</td>
                    <td><input type="number" name="age"></td>
                </tr>
                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" name="gender" value="male" id="male">
                        <label for="male">ชาย</label>
                        <input type="radio" name="gender" value="female" id="female">
                        <label for="female">หญิง</label>
                    </td>
                </tr>
                <tr>
                    <td>รูป</td>
                    <td><input type="file" id="myfile" name="myfile"></td>
                </tr>
                <tr>
                    <td>ตอนบ่าย</td>
                    <td><textarea name="afternoon"></textarea></td>
                </tr>
                <tr>
                    <td>สีที่ชอบ</td>
                    <td>
                        <select id="color" name="color">
                            <option value="orange">ส้ม</option>
                            <option value="red">แดง</option>
                            <option value="green">เขียว</option>
                            <option value="blue">ฟ้า</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" name="music" value="life" id="life">
                        <label for="life">ชีวิต</label>
                        <input type="radio" name="music" value="country" id="country">
                        <label for="country">ลูกทุ่ง</label>
                        <input type="radio" name="music" value="other" id="other">
                        <label for="other">อื่นๆ</label>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="checkbox" name="agree" id="agree">
                        <label for="agree">การรักษาให้ที่นี่</label>
                    </td>
                </tr>
                <tr>
                    <td><input type="reset" value="Reset"></td>
                    <td><input type="submit" value="Submit"></td>
                </tr>
            </tbody>
        </table>
    </form>
</body>
</html>