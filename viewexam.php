<?php
    include('uhead.php');
    include('dbconnect.php');
?>
    <style>
        h1 {
            color: #fff;
        }
        .background-container {
            width: 100%; /* Full width */
            height: 800px; /* Set your desired height */
            background-image: url('./assets/images/apply-bg.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .content {
            text-align: center;
            color: #fff; /* Adjust color to ensure visibility against the background */
        }
        
        .container1 {
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            color: black;
        }
        td {
            color: grey;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        a {
            text-decoration: none;
            color: #007bff;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>

    <div class="background-container">
        <div class="content">
           

        <div class="container1">
        <table>
            <thead>
                <tr>
                    <th>Sr no</th>
                    <th>Test Name</th>
                    <th>Date Posted</th>
                    <th>Total Questions</th>
                    <th>Attend</th>         
                </tr>
            </thead>
            <tbody>
                <?php
                $q = "SELECT * FROM mainpage";
                $m = mysql_query($q, $conn);
                $i = 1;
                while ($r = mysql_fetch_assoc($m)) {
                    ?>
                    <tr>
                        <td><?php echo $i ?></td> 
                        <td><?php echo $r['testname'] ?></td>              
                        <td><?php echo $r['dated'] ?></td>
                        <td><?php echo $r['qnno'] ?></td>
                        <td>
                            <a href="viewtest.php?id=<?php echo $r['testid']; ?>">
                                ATTEND TEST
                            </a>
                        </td>
                    </tr>
                    <?php
                    $i++;
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
