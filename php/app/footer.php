    </main>
    <footer class="mobile-footer">
        <nav>
            <a href="dashboard.php" class="<?php 
                    if($_SESSION["current_page"] === 'dashboard'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-house"></i>
                <span>Accueil</span>
            </a>
            <a href="calendar.php" class="<?php 
                    if($_SESSION["current_page"] === 'calendar'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-calendar"></i>
                <span>Planning</span>
            </a>
            <a href="documents.php" class="<?php 
                    if($_SESSION["current_page"] === 'documents'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-book"></i>
                <span>Documents</span>
            </a>
            <a href="messages.php" class="<?php 
                    if($_SESSION["current_page"] === 'messages'){echo 'active';}
                    else{echo'';} ?>">
                <i class="fa-solid fa-paper-plane"></i>
                <span>Messages</span>
            </a>
        </nav>
    </footer>
</body>
</html>

