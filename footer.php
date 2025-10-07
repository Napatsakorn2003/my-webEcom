<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Website Title</title>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body, h2, h4, h6 {
            font-family: 'Kanit', sans-serif;
        }
        .schedule-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .schedule {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 400px;
            margin: 10px 0;
        }
        .day, .time {
            flex: 1;
            text-align: left;
        }
        .time {
            text-align: right;
        }
    </style>
</head>
<body>
<div class="colorlib-partner">
			<div class="container">
				<div class="row">
					<div class="col-sm-8 offset-sm-2 text-center colorlib-heading colorlib-heading-sm">
						<h2>Trusted Partners</h2>
					</div>
				</div>
				<div class="row">
					<div class="col partner-col text-center">
						<img src="img/br/brand-1.jpg" class="img-fluid" alt="Free html4 bootstrap 4 template">
					</div>
					<div class="col partner-col text-center">
						<img src="img/br/brand-2.jpg" class="img-fluid" alt="Free html4 bootstrap 4 template">
					</div>
					
					<!-- <div class="col partner-col text-center">
						<img src="img/br/keds.png" class="img-fluid" alt="Free html4 bootstrap 4 template">
					</div> -->
					<div class="col partner-col text-center">
						<img src="img/br/tiger.png" class="img-fluid" alt="Free html4 bootstrap 4 template">
					</div>

					<div class="col partner-col text-center">
						<img src="img/br/con.png" class="img-fluid" alt="Free html4 bootstrap 4 template">
					</div>
					<div class="col partner-col text-center">
						<img src="img/br/bal.png" class="img-fluid" alt="Free html4 bootstrap 4 template">
					</div>
					


					
					<div class="col partner-col text-center">
						<img src="img/br/brand-5.jpg" class="img-fluid" alt="Free html4 bootstrap 4 template">
					</div>

					
				</div>
			</div>
		</div>
 <footer>
    <div class="footer-container">
        <!-- ฝั่งซ้าย: ข้อมูล -->
        <div class="footer-left">
        
            <h4>ที่อยู่</h4>
            <p>29/1 สันคูเมือง ตำบลในเมือง อำเภอเมืองเพชรบูรณ์ เพชรบูรณ์ 67000</p>

            <h4 class="footer-title">เวลาทำการ</h4>
            <div class="schedule-container">
                <div class="schedule"><div class="day">วันจันทร์</div><div class="time">9:00-21:00</div></div>
                <div class="schedule"><div class="day">วันอังคาร</div><div class="time">9:00-21:00</div></div>
                <div class="schedule"><div class="day">วันพุธ</div><div class="time">9:00-21:00</div></div>
                <div class="schedule"><div class="day">วันพฤหัสบดี</div><div class="time">9:00-21:00</div></div>
                <div class="schedule"><div class="day">วันศุกร์</div><div class="time">9:00-21:00</div></div>
                <div class="schedule"><div class="day">วันเสาร์</div><div class="time">9:00-21:00</div></div>
                <div class="schedule"><div class="day">วันอาทิตย์</div><div class="time">9:00-21:00</div></div>
            </div>

            <h6 class="footer-contact">
                <a href="tel:0611431239">เบอร์โทรติดต่อ: 061 143 1239</a>
            </h6>
        </div>

        <!-- ฝั่งขวา: แผนที่ -->
        <div class="footer-right">
            <p class="schedule">ตำแหน่งบนแผนที่</p>
            <iframe 
                src="https://www.google.com/maps?q=29/1+สันคูเมือง+ตำบลในเมือง+อำเภอเมืองเพชรบูรณ์+เพชรบูรณ์+67000&output=embed"
                width="100%" 
                height="500" 
                style="border:0; border-radius:8px;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</footer>

<style>
    footer {
        padding: 40px 20px;
        border-top: 1px solid #ccc;
        margin-top: 50px;
        background-color: #fff;
    }

    .footer-container {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 30px;
        max-width: 1000px;
        margin: 0 auto;
    }

    .footer-left, .footer-right {
        flex: 1;
        min-width: 300px;
    }

    .footer-left h4 {
        font-weight: 600;
        margin-bottom: 10px;
    }

    .footer-left p {
        margin-bottom: 20px;
        font-weight: 400;
    }

    .footer-title {
        margin-top: 20px;
        margin-bottom: 10px;
    }

    .schedule-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        margin-bottom: 15px;
    }

    .schedule {
        display: flex;
        justify-content: space-between;
        width: 100%;
        max-width: 350px;
        border-bottom: 1px dashed #ccc;
        padding: 5px 0;
    }

    .day {
        text-align: left;
        font-weight: 400;
    }

    .time {
        text-align: right;
        font-weight: 400;
    }

    .footer-contact {
        margin-top: 20px;
        text-align: center;
    }

    .footer-contact a {
        text-decoration: none;
        color: inherit;
    }

    .footer-contact a:hover {
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .footer-container {
            flex-direction: column;
            align-items: center;
        }
        .footer-right iframe {
            height: 300px;
        }
    }
</style>


</body>
</html>
