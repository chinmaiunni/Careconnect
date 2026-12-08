<style type="text/css">
.user-nav{
    position:sticky;
    top:0;
    z-index:50;
    background:rgba(255,255,255,0.88);
    border-bottom:1px solid rgba(26,122,110,0.12);
    backdrop-filter:blur(18px);
}

.user-nav-inner{
    width:min(1180px,calc(100% - 36px));
    margin:0 auto;
    min-height:84px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:22px;
}

.user-logo{
    color:#143d38;
    text-decoration:none;
    font-size:1.35rem;
    font-weight:800;
    letter-spacing:-0.04em;
    white-space:nowrap;
}

.user-logo span{
    color:#1a7a6e;
}

.top-actions{
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:12px;
    flex-wrap:nowrap;
}

.nav-button,
.top-actions > a{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-height:40px;
    padding:0 16px;
    border:1px solid rgba(26,122,110,0.16);
    border-radius:999px;
    color:#244a45;
    background:rgba(255,255,255,0.72);
    text-decoration:none;
    font-size:0.88rem;
    font-weight:700;
    font-family:inherit;
    cursor:pointer;
    white-space:nowrap;
}

.nav-button:hover,
.top-actions > a:hover{
    color:#ffffff;
    background:#1a7a6e;
}

.nav-dropdown{
    position:relative;
}

.nav-menu{
    position:absolute;
    right:0;
    top:calc(100% + 12px);
    width:230px;
    padding:10px;
    border-radius:18px;
    background:rgba(255,255,255,0.96);
    border:1px solid rgba(26,122,110,0.14);
    box-shadow:0 22px 55px rgba(13,30,28,0.16);
    opacity:0;
    visibility:hidden;
    transform:translateY(8px);
    transition:all 0.2s ease;
    z-index:60;
}

.nav-dropdown:hover .nav-menu,
.nav-dropdown:focus-within .nav-menu{
    opacity:1;
    visibility:visible;
    transform:translateY(0);
}

.nav-menu a{
    display:block;
    padding:12px 14px;
    border-radius:13px;
    color:#173632;
    text-decoration:none;
    font-size:0.92rem;
    font-weight:700;
}

.nav-menu a span{
    display:block;
    margin-top:3px;
    color:#6b7e7a;
    font-size:0.8rem;
    font-weight:500;
}

.nav-menu a:hover{
    color:#1a7a6e;
    background:rgba(26,122,110,0.08);
}

.top-actions .logout-link{
    color:#ffffff;
    border-color:#1a7a6e;
    background:linear-gradient(135deg,#1a7a6e,#36b9a5);
    box-shadow:0 12px 24px rgba(26,122,110,0.20);
}

@media(max-width:980px){
    .user-nav-inner{
        min-height:auto;
        padding:18px 0;
        align-items:flex-start;
        flex-direction:column;
    }

    .top-actions{
        width:100%;
        flex-wrap:wrap;
        justify-content:flex-start;
    }
}
</style>

<nav class="user-nav">
    <div class="user-nav-inner">
        <a href="Homepage.php" class="user-logo">Care<span>Connect</span></a>
        <div class="top-actions">
            <a href="Homepage.php">Dashboard</a>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Care</button>
                <div class="nav-menu">
                    <a href="ViewNurses.php">View Nurses <span>Find available home nurses</span></a>
                    <a href="MyBookings.php">My Bookings <span>Track care and payments</span></a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Pharmacy</button>
                <div class="nav-menu">
                    <a href="ViewPharmacy.php">Send Prescription <span>Request medicine support</span></a>
                    <a href="MyMedicineRequests.php">Medicine Requests <span>Track orders and OTP delivery</span></a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Support</button>
                <div class="nav-menu">
                    <a href="MyComplaints.php">My Complaints <span>View complaint status</span></a>
                    <a href="MyFeedback.php">Feedback <span>Give feedback after completion</span></a>
                </div>
            </div>

            <div class="nav-dropdown">
                <button type="button" class="nav-button">Account</button>
                <div class="nav-menu">
                    <a href="MyProfile.php">My Profile <span>View account details</span></a>
                    <a href="EditProfile.php">Edit Profile <span>Update personal details</span></a>
                    <a href="ChangePassword.php">Change Password <span>Secure your account</span></a>
                </div>
            </div>

            <a href="../Guest/Login.php" class="logout-link">Logout</a>
        </div>
    </div>
</nav>
