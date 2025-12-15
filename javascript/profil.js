function shareProfile() {
    const url = window.location.href;
    if (navigator.share) {
        navigator.share({ title: 'Profil SchoolHub', url: url });
    } else {
        navigator.clipboard.writeText(url);
        alert('Lien copié !');
    }
}