    </main>
    <footer class="mobile-footer">
        <nav>
            <a href="dashboard.php?page=dashboard" class="<?php 
                    if($_SESSION["current_page"] === 'dashboard'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-house"></i>
                <span>Accueil</span>
            </a>
            <a href="calendar.php?page=calendar" class="<?php 
                    if($_SESSION["current_page"] === 'calendar'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-calendar"></i>
                <span>Planning</span>
            </a>
            <a href="documents.php?page=documents" class="<?php 
                    if($_SESSION["current_page"] === 'documents'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-book"></i>
                <span>Documents</span>
            </a>
            <a href="messages.php?page=messages" class="<?php 
                    if($_SESSION["current_page"] === 'messages'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Messages</span>
            </a>
             <a href="../logout.php" class="deco">Déconnexion</a>
        </nav>
    </footer>
</body>
</html>

