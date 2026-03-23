<?php
// Include database configuration
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - HR Management System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <div class="auth-card">
            
            <h2>Create Account</h2>
            
            <form action="#" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number">
                    </div>
                    
                    <div class="form-group">
                        <label for="armyId">Personal Number</label>
                        <input type="text" id="armyId" name="armyId" placeholder="Enter your army ID">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="rank">Rank</label>
                        <select id="rank" name="rank" class="form-control rank-select" required>
                            <option value="">Select Your Rank</option>
                            <option value="General">General (सेनापति)</option>
                            <option value="Lieutenant General">Lieutenant General (उप-सेनापति)</option>
                            <option value="Major General">Major General (महासेनानी)</option>
                            <option value="Brigadier General">Brigadier General (ब्रिगेडियर)</option>
                            <option value="Colonel">Colonel (कर्णेल)</option>
                            <option value="Lieutenant Colonel">Lieutenant Colonel (उप-कर्णेल)</option>
                            <option value="Major">Major (मेजर)</option>
                            <option value="Captain">Captain (क्याप्टेन)</option>
                            <option value="Lieutenant">Lieutenant (सहायक अधिकारी)</option>
                            <option value="Second Lieutenant">Second Lieutenant (उप-सहायक अधिकारी)</option>
                            <option value="Subedar Major">Subedar Major (सुबेदार मेजर)</option>
                            <option value="Subedar">Subedar (सुबेदार)</option>
                            <option value="Naib Subedar">Naib Subedar (नायब सुबेदार)</option>
                            <option value="Havildar">Havildar (हवलदार)</option>
                            <option value="Naik">Naik (नाइक)</option>
                            <option value="Lance Naik">Lance Naik (लान्स नाइक)</option>
                            <option value="Soldier">Soldier (सैनिक)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="unit_id">Office</label>
                        <select id="unit_id" name="unit_id" class="form-control office-select" required>
                            <option value="">Select Office</option>
                            <?php
                            $office_sql = "SELECT OFFCODE, OFFICE_UNICODE FROM defoffice WHERE `STATUS`=1 ORDER BY OFFICE_UNICODE";
                            $office_result = mysqli_query($conn, $office_sql);
                            if($office_result){
                                while($office_row = mysqli_fetch_assoc($office_result)){
                                    echo "<option value='{$office_row['OFFCODE']}'>{$office_row['OFFICE_UNICODE']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm-password">Confirm Password</label>
                    <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm your password" required>
                </div>
                
                
                <button type="submit" class="btn">Create Account</button>
            </form>
            
            <div class="divider">
                <span>or</span>
            </div>
            
            <p class="switch-link">
                Already have an account? <a href="login.html">Sign In</a>
            </p>
        </div>
    </div>
    
    <?php mysqli_close($conn); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.rank-select, .office-select').select2();
        });
    </script>
</body>
</html>