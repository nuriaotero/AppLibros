
    <header>
       
            <div class="header-content">
               
             
                    <ul class="nav-menu">
                       <div class="logo">
                    <a href="index.php">
                        <img src="img/logo.png" alt="logo">
                    </a>
                </div>
                         <?php if (isset($_SESSION['login'])): ?>
                            <li>
                                
                                <div class="user-greetings">
                                    <span class="user-greeting">
                                        
                                       <p> Hola, <b><?php echo htmlspecialchars($_SESSION['login']); ?></b></p>
                                    </span>
                                    
                                    <div class="dropdown">
                                      
                                        <a href="dashboard.php">Mi Perfil</a>
                                        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
                                    </div>
                                </div>
                            </li>
                        <?php else: ?>
                            <li><a href="includes/login.php">Iniciar Sesión</a></li>
                            <li><a href="includes/register.php">Registrarse</a></li>
                        <?php endif; ?>
                    </ul>
                
            </div>
        
    </header>
  
