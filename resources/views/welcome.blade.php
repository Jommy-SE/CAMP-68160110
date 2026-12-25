<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Workshop #HTML - FORM</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #060b16;
      background-image:
        radial-gradient(circle at 20% 15%, rgba(34, 211, 238, 0.16), transparent 42%),
        radial-gradient(circle at 85% 80%, rgba(129, 140, 248, 0.16), transparent 45%),
        linear-gradient(rgba(34, 211, 238, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(34, 211, 238, 0.05) 1px, transparent 1px);
      background-size: 100% 100%, 100% 100%, 32px 32px, 32px 32px;
      font-family: "Tahoma", "Segoe UI", sans-serif;
      color: #e2f1ff;
      padding: 28px 16px;
    }
    .card {
      position: relative;
      width: 100%;
      max-width: 590px;
      background: rgba(11, 20, 38, 0.9);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(34, 211, 238, 0.45);
      border-radius: 14px;
      padding: 28px 34px;
      box-shadow:
        0 0 0 1px rgba(99, 102, 241, 0.2),
        0 20px 50px rgba(0, 0, 0, 0.65),
        0 0 32px rgba(34, 211, 238, 0.12);
    }
    .card::before {
      content: "SYS // FORM-V2.6";
      position: absolute;
      top: 12px;
      right: 18px;
      font-family: Consolas, "Courier New", monospace;
      font-size: 11px;
      letter-spacing: 1.4px;
      color: #22d3ee;
      opacity: 0.85;
    }
    h1 {
      margin: 0 0 22px 0;
      padding-bottom: 12px;
      border-bottom: 1px solid rgba(34, 211, 238, 0.3);
      font-family: Georgia, "Times New Roman", serif;
      font-size: 30px;
      letter-spacing: 0.5px;
      color: #f0f9ff;
      text-shadow: 0 0 18px rgba(34, 211, 238, 0.35);
    }
    .row {
      display: grid;
      grid-template-columns: 136px 1fr;
      gap: 12px;
      align-items: center;
      margin-bottom: 13px;
    }
    .row.top { align-items: start; }
    .row.top > label { padding-top: 8px; }
    label {
      font-size: 14px;
      font-weight: 600;
      color: #9be7ff;
    }
    input[type="text"],
    input[type="date"],
    input[type="number"],
    input[type="file"],
    select,
    textarea {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid rgba(56, 189, 248, 0.32);
      border-radius: 8px;
      font-size: 14px;
      font-family: inherit;
      background: rgba(6, 13, 27, 0.85);
      color: #f8fafc;
      transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
    }
    input[type="text"]:focus,
    input[type="date"]:focus,
    input[type="number"]:focus,
    select:focus,
    textarea:focus {
      outline: none;
      background: rgba(10, 24, 48, 0.96);
      border-color: #22d3ee;
      box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.2), 0 0 14px rgba(34, 211, 238, 0.25);
    }
    input[type="date"] {
      color-scheme: dark;
    }
    input[type="file"]::file-selector-button {
      margin-right: 10px;
      padding: 6px 12px;
      border: 1px solid rgba(34, 211, 238, 0.6);
      border-radius: 6px;
      background: rgba(34, 211, 238, 0.14);
      color: #67e8f9;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
    }
    input[type="file"]::file-selector-button:hover {
      background: rgba(34, 211, 238, 0.26);
    }
    textarea {
      min-height: 106px;
      resize: vertical;
    }
    .options {
      display: flex;
      flex-wrap: wrap;
      gap: 8px 10px;
    }
    .options label {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border: 1px solid rgba(129, 140, 248, 0.35);
      border-radius: 999px;
      background: rgba(15, 28, 56, 0.72);
      font-size: 13.5px;
      font-weight: 500;
      color: #dbeafe;
      cursor: pointer;
      transition: border-color 0.15s, background-color 0.15s, box-shadow 0.15s;
    }
    .options label:hover {
      border-color: #22d3ee;
      background: rgba(34, 211, 238, 0.12);
      box-shadow: 0 0 12px rgba(34, 211, 238, 0.18);
    }
    .options input[type="radio"] {
      accent-color: #22d3ee;
      margin: 0;
    }
    .consent {
      display: flex;
      align-items: center;
      gap: 9px;
      margin: 18px 0 22px;
      padding: 10px 14px;
      border-radius: 8px;
      background: rgba(34, 211, 238, 0.08);
      border: 1px solid rgba(34, 211, 238, 0.35);
      font-size: 14px;
    }
    .consent input[type="checkbox"] {
      width: 16px;
      height: 16px;
      accent-color: #22d3ee;
      cursor: pointer;
    }
    .consent label {
      font-weight: 500;
      color: #cffafe;
      cursor: pointer;
    }
    .actions {
      display: flex;
      justify-content: space-between;
      gap: 12px;
    }
    button {
      padding: 10px 24px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      letter-spacing: 0.4px;
      cursor: pointer;
      transition: transform 0.12s, box-shadow 0.15s, background-color 0.15s;
    }
    button:active {
      transform: translateY(1px);
    }
    button[type="reset"] {
      background: transparent;
      color: #cbd5e1;
      border: 1px solid rgba(148, 163, 184, 0.45);
    }
    button[type="reset"]:hover {
      border-color: #e2e8f0;
      color: #ffffff;
      background: rgba(255, 255, 255, 0.06);
    }
    button[type="submit"] {
      background: linear-gradient(135deg, #06b6d4 0%, #3b82f6 55%, #8b5cf6 100%);
      color: #ffffff;
      border: none;
      box-shadow: 0 0 18px rgba(34, 211, 238, 0.4), 0 8px 20px rgba(59, 130, 246, 0.3);
    }
    button[type="submit"]:hover {
      filter: brightness(1.1);
      box-shadow: 0 0 24px rgba(34, 211, 238, 0.65);
    }
  </style>
</head>
<body>
  <div class="card">
    <h1>Workshop #HTML - FORM</h1>
    <form action="#" method="post" enctype="multipart/form-data">
      <div class="row">
        <label for="firstname">ชื่อ</label>
        <input type="text" id="firstname" name="firstname">
      </div>

      <div class="row">
        <label for="lastname">สกุล</label>
        <input type="text" id="lastname" name="lastname">
      </div>

      <div class="row">
        <label for="birthdate">วัน/เดือน/ปีเกิด</label>
        <input type="date" id="birthdate" name="birthdate">
      </div>

      <div class="row">
        <label for="age">อายุ</label>
        <input type="number" id="age" name="age" min="1" max="120">
      </div>

      <div class="row">
        <label>เพศ</label>
        <div class="options">
          <label><input type="radio" name="gender" value="male"> ชาย</label>
          <label><input type="radio" name="gender" value="female"> หญิง</label>
        </div>
      </div>

      <div class="row">
        <label for="photo">รูป</label>
        <input type="file" id="photo" name="photo">
      </div>

      <div class="row top">
        <label for="address">ที่อยู่</label>
        <textarea id="address" name="address"></textarea>
      </div>

      <div class="row">
        <label for="fav_color">สีที่ชอบ</label>
        <select id="fav_color" name="fav_color">
          <option value="red" selected>สีแดง</option>
          <option value="blue">สีน้ำเงิน</option>
          <option value="green">สีเขียว</option>
          <option value="yellow">สีเหลือง</option>
          <option value="pink">สีชมพู</option>
          <option value="black">สีดำ</option>
        </select>
      </div>

      <div class="row">
        <label>แนวเพลงที่ชอบ</label>
        <div class="options">
          <label><input type="radio" name="music" value="life"> เพื่อชีวิต</label>
          <label><input type="radio" name="music" value="lukthung"> ลูกทุ่ง</label>
          <label><input type="radio" name="music" value="other"> อื่นๆ</label>
        </div>
      </div>

      <div class="consent">
        <input type="checkbox" id="consent" name="consent" value="1">
        <label for="consent">ยินยอมให้เก็บข้อมูล</label>
      </div>

      <div class="actions">
        <button type="reset">Reset</button>
        <button type="submit">Submit</button>
      </div>
    </form>
  </div>
</body>
</html>