<!DOCTYPE html>
<html>

<head>
    <title>Workshop#HTML-FORM</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
    </style>
</head>

<body>
    <h1>Workshop#HTML-FORM</h1>
    <form>
        <table>
            <tr>
                <td><label for="name">ชื่อ</label></td>
                <td><input type="text" id="name" name="name"></td>
            </tr>
            <tr>
                <td><label for="name">สกุล</label></td>
                <td><input type="text" id="name" name="name"></td>
            </tr>
            <tr>
                <td><label for="date">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date"></td>
            </tr>
            <tr>
                <td><label for="sex">เพศ</label></td>
                <td><input type="radio" id="m" name="input_sex" value="m">
                    <label for="m">ชาย</label>
                    <input type="radio" id="w" name="input_sex" value="w">
                    <label for="w">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="picture">รูป</label></td>
                <td><input type="file" id="myfile" name="myfile"></td>
            </tr>
            <tr>
                <td><label for="address">ที่อยู่</label></td>
                <td>
                    <textarea rows="5" cols="25"></textarea>
                </td>
            </tr>
            <tr>
                <td><label for="Favorite_color">สีที่ชอบ</label></td>
                <td><select id="color" name="color">
                        <option value="red">สีแดง</option>
                        <option value="green">สีเขียว</option>
                        <option value="blue">สีฟ้า</option>
                        <option value="yellow">สีเหลือง</option>
                    </select></td>
            </tr>
            <tr>
                <td><label for="music">แนวเพลงที่ชอบ</label></td>
                <td><input type="radio" id="FL" name="input_music" value="FL">
                    <label for="FL">เพื่อชีวิต</label>
                    <input type="radio" id="LT" name="input_music" value="LT">
                    <label for="LT">ลูกทุ่ง</label>
                    <input type="radio" id="other" name="input_music" value="other">
                    <label for="other">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td><input type="checkbox" id="vehicle1" name="vehicle1" value="Bike">
                    <label for="agree">ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>
            <tr>
                <td><input type="reset" value="Reset"></td>
                <td><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>

</body>

</html>
