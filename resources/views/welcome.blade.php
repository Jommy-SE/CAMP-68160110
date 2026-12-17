<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>THUNDORN PHAKBADIN — RESUME</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    body {
      background-color: #dce6f2;
      font-family: Tahoma, "Segoe UI", sans-serif;
      color: #1e293b;
      padding: 24px 14px;
      line-height: 1.48;
    }
    .sheet {
      width: 100%;
      max-width: 794px;
      margin: 0 auto;
      background-color: #ffffff;
      box-shadow: 0 14px 32px rgba(23, 37, 84, 0.16);
      overflow: hidden;
      border-radius: 6px;
    }
    .top-header {
      display: grid;
      grid-template-columns: 1fr 164px;
      background-color: #172554;
      border-bottom: 5px solid #38bdf8;
    }
    .banner-left {
      padding: 28px 24px 24px 30px;
      color: #ffffff;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .banner-left h1 {
      font-family: Georgia, "Times New Roman", serif;
      font-size: 29px;
      font-weight: 700;
      letter-spacing: 1.2px;
      text-transform: uppercase;
      line-height: 1.12;
      color: #ffffff;
    }
    .banner-left .subtitle {
      font-family: Tahoma, sans-serif;
      font-size: 12px;
      letter-spacing: 1.3px;
      text-transform: uppercase;
      color: #bae6fd;
      margin-top: 9px;
      font-weight: 700;
    }
    .banner-left .mini-tag {
      margin-top: 12px;
      font-size: 12.5px;
      color: #e2e8f0;
    }
    .photo-box {
      background-color: #1e3a8a;
      padding: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .photo-frame {
      width: 100%;
      height: 166px;
      background-color: #e0f2fe;
      border: 4px solid #ffffff;
      box-shadow: 0 6px 16px rgba(15, 23, 42, 0.28);
      overflow: hidden;
      border-radius: 4px;
    }
    .photo-frame img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center top;
      display: block;
    }
    .body-grid {
      display: grid;
      grid-template-columns: 1.35fr 0.95fr;
      align-items: stretch;
    }
    .main-col {
      padding: 20px 22px 24px 30px;
      background-color: #ffffff;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 16px;
    }
    .side-col {
      padding: 20px 24px 24px 22px;
      background-color: #f0f7ff;
      border-left: 2px solid #dbeafe;
    }
    .block {
      margin-bottom: 15px;
    }
    .main-col .block {
      margin-bottom: 0;
    }
    .block:last-child {
      margin-bottom: 0;
    }
    .block-title {
      font-family: Georgia, "Times New Roman", serif;
      font-size: 13px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.9px;
      color: #0f172a;
      background-color: #e0f2fe;
      border-left: 4px solid #0284c7;
      padding: 5px 10px;
      border-radius: 0 6px 6px 0;
      margin-bottom: 9px;
    }
    .side-col .block-title {
      background-color: #dbeafe;
      border-left-color: #1d4ed8;
    }
    .profile-text {
      font-size: 13px;
      color: #334155;
      line-height: 1.58;
      background-color: #f8fafc;
      padding: 11px 13px;
      border-radius: 6px;
      border: 1px solid #e2e8f0;
    }
    .edu-entry {
      margin-bottom: 8px;
      padding: 7px 11px;
      border-radius: 6px;
      background-color: #f8fafc;
      border: 1px solid #e2e8f0;
    }
    .edu-entry:last-child {
      margin-bottom: 0;
    }
    .edu-row-top {
      display: flex;
      justify-content: space-between;
      align-items: baseline;
      gap: 8px;
      flex-wrap: wrap;
    }
    .edu-school {
      font-size: 13px;
      font-weight: 700;
      color: #0f172a;
    }
    .edu-meta {
      font-size: 11.5px;
      color: #0369a1;
      font-weight: 700;
      white-space: nowrap;
    }
    .edu-school-en {
      font-size: 11.5px;
      color: #475569;
      font-style: italic;
      margin-top: 1px;
    }
    .learn-entry {
      margin-bottom: 8px;
      padding: 8px 11px;
      border-radius: 6px;
      background-color: #f8fafc;
      border: 1px solid #e2e8f0;
    }
    .learn-entry:last-child {
      margin-bottom: 0;
    }
    .learn-topic {
      font-size: 12.5px;
      font-weight: 700;
      color: #0f172a;
    }
    .learn-desc {
      font-size: 12px;
      color: #475569;
      margin-top: 2px;
      line-height: 1.48;
    }
    .info-list,
    .contact-list,
    .lang-list {
      list-style: none;
      background-color: #ffffff;
      padding: 9px 11px;
      border-radius: 6px;
      border: 1px solid #bfdbfe;
    }
    .info-list li,
    .contact-list li,
    .lang-list li {
      font-size: 12.5px;
      color: #1e293b;
      margin-bottom: 5px;
      word-break: break-word;
    }
    .info-list li:last-child,
    .contact-list li:last-child,
    .lang-list li:last-child {
      margin-bottom: 0;
    }
    .info-label,
    .contact-label,
    .lang-label {
      font-weight: 700;
      color: #1d4ed8;
      margin-right: 4px;
    }
    .pill-list {
      list-style: none;
      display: flex;
      flex-wrap: wrap;
      gap: 6px;
    }
    .pill-list li {
      font-size: 12px;
      font-weight: 700;
      color: #0c4a6e;
      background-color: #ffffff;
      border: 1px solid #7dd3fc;
      padding: 4px 10px;
      border-radius: 999px;
    }
    .bullet-list {
      padding-left: 18px;
      background-color: #ffffff;
      padding-top: 8px;
      padding-bottom: 8px;
      padding-right: 11px;
      border-radius: 6px;
      border: 1px solid #bfdbfe;
    }
    .bullet-list li {
      font-size: 12.5px;
      color: #334155;
      margin-bottom: 4px;
    }
    .bullet-list li:last-child {
      margin-bottom: 0;
    }
    @media print {
      body {
        background: none;
        padding: 0;
      }
      .sheet {
        max-width: 794px;
        box-shadow: none;
        border-radius: 0;
      }
    }
    @media (max-width: 720px) {
      .top-header {
        grid-template-columns: 1fr;
      }
      .banner-left {
        padding: 22px 20px 14px 20px;
      }
      .photo-box {
        background-color: #172554;
        padding: 0 20px 20px 20px;
        justify-content: flex-end;
      }
      .photo-frame {
        width: 145px;
        height: 170px;
      }
      .body-grid {
        grid-template-columns: 1fr;
      }
      .main-col {
        padding: 18px 20px 10px 20px;
        justify-content: flex-start;
      }
      .side-col {
        padding: 14px 20px 22px 20px;
        border-left: none;
        border-top: 2px solid #dbeafe;
      }
    }
  </style>
</head>
<body>
  <div class="sheet">
    <header class="top-header">
      <div class="banner-left">
        <h1>THUNDORN PHAKBADIN</h1>
        <div class="subtitle">Software Engineering Student • Burapha University</div>
        <div class="mini-tag">คณะวิทยาการสารสนเทศ • มหาวิทยาลัยบูรพา</div>
      </div>
      <div class="photo-box">
        <div class="photo-frame">
          <img src="profile.jpg" alt="THUNDORN PHAKBADIN">
        </div>
      </div>
    </header>

    <div class="body-grid">
      <main class="main-col">
        <section class="block">
          <h2 class="block-title">PERSONAL PROFILE</h2>
          <p class="profile-text">
            นักศึกษาสาขาวิศวกรรมซอฟต์แวร์ มหาวิทยาลัยบูรพา กำลังหัดเขียนโค้ดและปูพื้นฐานงานสายซอฟต์แวร์ทีละขั้น ชอบลองทำอะไรใหม่ๆ ด้านไอทีและเทคโนโลยี ส่วนเวลาว่างมักเล่นเปียโนและฟังเพลง
          </p>
        </section>

        <section class="block">
          <h2 class="block-title">EDUCATIONAL HISTORY</h2>

          <div class="edu-entry">
            <div class="edu-row-top">
              <div class="edu-school">มหาวิทยาลัยบูรพา — คณะวิทยาการสารสนเทศ</div>
              <div class="edu-meta">ปัจจุบัน</div>
            </div>
            <div class="edu-school-en">Burapha University • Software Engineering</div>
          </div>

          <div class="edu-entry">
            <div class="edu-row-top">
              <div class="edu-school">โรงเรียนสาธิตพิบูลบำเพ็ญ มหาวิทยาลัยบูรพา</div>
              <div class="edu-meta">ม.4 – ม.6</div>
            </div>
            <div class="edu-school-en">Piboonbumpen Demonstration School</div>
          </div>

          <div class="edu-entry">
            <div class="edu-row-top">
              <div class="edu-school">โรงเรียนสารสาสน์วิเทศบูรพา</div>
              <div class="edu-meta">ม.1 – ม.3</div>
            </div>
            <div class="edu-school-en">Sarasas Witaed Burapha School</div>
          </div>

          <div class="edu-entry">
            <div class="edu-row-top">
              <div class="edu-school">โรงเรียนอนุบาลชลบุรี</div>
              <div class="edu-meta">ป.1 – ป.6</div>
            </div>
            <div class="edu-school-en">Anubanchonburi School</div>
          </div>

          <div class="edu-entry">
            <div class="edu-row-top">
              <div class="edu-school">โรงเรียนอนุบาลภักดีพรรณ</div>
              <div class="edu-meta">อ.1 – อ.3</div>
            </div>
            <div class="edu-school-en">Phakdeephan School</div>
          </div>
        </section>

        <section class="block">
          <h2 class="block-title">CURRENTLY LEARNING</h2>

          <div class="learn-entry">
            <div class="learn-topic">HTML &amp; CSS Fundamentals</div>
            <div class="learn-desc">ฝึกจัดโครงสร้างหน้าเว็บ การวางเลย์เอาต์ และปรับแต่งรูปแบบด้วยตัวเอง</div>
          </div>

          <div class="learn-entry">
            <div class="learn-topic">Git &amp; GitHub Workflow</div>
            <div class="learn-desc">หัดเก็บประวัติการแก้ไขโค้ดและจัดการไฟล์งานให้เป็นระเบียบ</div>
          </div>

          <div class="learn-entry">
            <div class="learn-topic">Programming &amp; Software Basics</div>
            <div class="learn-desc">ทบทวนตรรกะการเขียนโปรแกรมและการทำงานของระบบซอฟต์แวร์เบื้องต้น</div>
          </div>
        </section>

        <section class="block">
          <h2 class="block-title">STUDY HABITS</h2>
          <p class="profile-text">
            เน้นลงมือทำจริงและลองแก้จุดที่สงสัยทีละขั้น ใช้เวลาว่างสลับกับการเล่นเปียโนเพื่อผ่อนคลายก่อนกลับมาอ่านหรือฝึกโค้ดต่อ
          </p>
        </section>
      </main>

      <aside class="side-col">
        <section class="block">
          <h2 class="block-title">PERSONAL INFO</h2>
          <ul class="info-list">
            <li><span class="info-label">Age:</span> 20 ปี</li>
            <li><span class="info-label">Birth Date:</span> 03/10/2006</li>
            <li><span class="info-label">Nationality:</span> ไทย</li>
          </ul>
        </section>

        <section class="block">
          <h2 class="block-title">CONTACT</h2>
          <ul class="contact-list">
            <li><span class="contact-label">Tel:</span> 063-5095565</li>
            <li><span class="contact-label">Email:</span> thunbadin@gmail.com</li>
            <li><span class="contact-label">IG:</span> jom_thundorn</li>
            <li><span class="contact-label">Line:</span> nongthundorn</li>
            <li><span class="contact-label">Address:</span> 114/222 ต.ห้วยกะปิ อ.เมือง จ.ชลบุรี 20130</li>
          </ul>
        </section>

        <section class="block">
          <h2 class="block-title">SKILLS SUMMARY</h2>
          <ul class="pill-list">
            <li>Java</li>
            <li>Canva</li>
            <li>การทำงานเป็นทีม</li>
            <li>เปียโน (ดนตรี)</li>
          </ul>
        </section>

        <section class="block">
          <h2 class="block-title">LANGUAGES</h2>
          <ul class="lang-list">
            <li><span class="lang-label">Thai:</span> Native</li>
            <li><span class="lang-label">English:</span> Basic (เบื้องต้น)</li>
          </ul>
        </section>

        <section class="block">
          <h2 class="block-title">STRENGTHS</h2>
          <ul class="bullet-list">
            <li>เปิดรับฟังความคิดเห็นและปรับตัวเข้ากับทีมได้ง่าย</li>
            <li>พร้อมเรียนรู้สิ่งใหม่ๆ และลงมือทำตามคำแนะนำ</li>
          </ul>
        </section>

        <section class="block">
          <h2 class="block-title">INTERESTS</h2>
          <ul class="bullet-list">
            <li>การเขียนโปรแกรม</li>
            <li>ด้านไอทีและเทคโนโลยี</li>
            <li>ดนตรีและเปียโน</li>
          </ul>
        </section>
      </aside>
    </div>
  </div>
</body>
</html>