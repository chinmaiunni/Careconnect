<style>
.nurse-footer{
    margin-top:52px;
    background:#102d29;
    color:rgba(255,255,255,0.78);
}
.nurse-footer-inner{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto;
    padding:28px 0;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:18px;
    flex-wrap:wrap;
}
.footer-brand{
    color:#ffffff;
    font-size:1.2rem;
    font-weight:800;
    letter-spacing:-0.04em;
}
.footer-brand span{ color:#43c8b4; }
.footer-copy{
    margin-top:4px;
    color:rgba(255,255,255,0.66);
    font-size:0.9rem;
}
.footer-links{
    display:flex;
    gap:14px;
    flex-wrap:wrap;
}
.footer-links a{
    color:rgba(255,255,255,0.78);
    text-decoration:none;
    font-size:0.9rem;
    font-weight:700;
}
.footer-links a:hover{ color:#43c8b4; }
</style>

<footer class="nurse-footer">
    <div class="nurse-footer-inner">
        <div>
            <div class="footer-brand">Care<span>Connect</span></div>
            <div class="footer-copy">&copy; 2026 CareConnect Home Nurse Dashboard</div>
        </div>
        <div class="footer-links">
            <a href="Homepage.php">Home</a>
            <a href="ViewBookings.php">Bookings</a>
            <a href="SelectServices.php">Services</a>
            <a href="Myprofile.php">Profile</a>
        </div>
    </div>
</footer>
