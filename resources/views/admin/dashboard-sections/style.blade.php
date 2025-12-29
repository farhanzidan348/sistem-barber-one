<style>
.stat-box{
    padding:16px;
    border-radius:12px;
    background:#FFFFFF; /* body putih */
    cursor:pointer;
    transition:.25s ease;
    box-shadow: 0 6px 16px rgba(0,0,0,.08);
}

/* ACTIVE STATE */
.stat-box.active{
    background: linear-gradient(135deg, #FFC300, #FFD60A);
}

/* HOVER */
.stat-box:hover{
    transform:translateY(-2px);
    box-shadow: 0 10px 24px rgba(0,0,0,.12);
}

/* TEXT */
.stat-box h6{
    margin:0;
    font-size:14px;
    font-weight:700;
    color:#6c757d;
}

.stat-box h3{
    margin:0;
    font-weight:800;
    color:#000814;
}
</style>
