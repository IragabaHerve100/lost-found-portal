<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lost Items</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

/* Body */
body{
    background:#f4f6f9;
    padding-top:100px; /* space for fixed header */
}

/* Add Button Section (Below Header) */
.add-section{
    text-align:center;
    margin:30px 0;
}

.add-btn{
    display:inline-block;
    padding:14px 35px;
    background:#dc3545; /* RED */
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s;
}

.add-btn:hover{
    background:#bb2d3b;
    transform:translateY(-3px);
}

/* Container */
.container{
    max-width:1200px;
    margin:auto;
    padding:0 20px 40px;
}

/* Section Title */
.container h3{
    text-align:center;
    background:#dc3545; /* RED */
    color:white;
    padding:12px;
    border-radius:6px;
    margin-bottom:30px;
}

/* Cards Grid */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
    gap:25px;
}

/* Card */
.card{
    background:white;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    padding:15px;
    transition:0.3s;
    border-left:6px solid #dc3545; /* RED */
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:8px;
    margin-bottom:12px;
}

.card h4{
    margin-bottom:8px;
}

.card p{
    color:#444;
    margin-bottom:8px;
    line-height:1.5;
}

.card small{
    color:#666;
    font-weight:bold;
}

/* Responsive */
@media (max-width:600px){
    .add-btn{
        width:90%;
    }
}
</style>
</head>

<body>

<?php include 'lhed.php'; ?><br><br><br>


<!-- Button Below Header -->
<div class="add-section">
    <a href="add_lost.php" class="add-btn">+ Add Lost Item</a>
</div>

<!-- Lost Items -->
<div class="container">
    <h3>Lost Items</h3>

    <div class="cards">

        <div class="card">
            <img src="https://via.placeholder.com/300x200">
            <h4>Lost Phone</h4>
            <p>Black Samsung phone lost near the school library on Monday afternoon.</p>
            <small>Location: Library</small>
        </div>

        <div class="card">
            <img src="https://via.placeholder.com/300x200">
            <h4>Student ID</h4>
            <p>Student ID card lost near the main gate during morning assembly.</p>
            <small>Location: Main Gate</small>
        </div>

    </div>
</div>

</body>
</html>
