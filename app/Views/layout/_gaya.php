<style>
    :root {
        --fds-primary: #0b6e8a;
        --fds-dark: #08485c;
        --fds-light: #e6f3f7;
        --fds-accent: #e0852b;
        --fds-sand: #fbf6ee;
    }
    body { background: #f4f8fa; }
    .btn-fds { background: var(--fds-primary); border-color: var(--fds-primary); color: #fff; }
    .btn-fds:hover { background: var(--fds-dark); border-color: var(--fds-dark); color: #fff; }
    .btn-accent { background: var(--fds-accent); border-color: var(--fds-accent); color: #fff; }
    .btn-accent:hover { background: #c4721f; border-color: #c4721f; color: #fff; }
    .text-fds { color: var(--fds-primary) !important; }
    .sidebar { background: linear-gradient(180deg, var(--fds-dark), var(--fds-primary)); min-height: 100vh; }
    .sidebar .brand { color: #fff; font-weight: 700; letter-spacing: .3px; }
    .sidebar .nav-link { color: rgba(255,255,255,.85); border-radius: .5rem; margin-bottom: .15rem; }
    .sidebar .nav-link:hover { background: rgba(255,255,255,.12); color: #fff; }
    .sidebar .nav-link.active { background: var(--fds-accent); color: #fff; font-weight: 600; }
    .kartu-ringkas { border: 0; border-left: 5px solid var(--fds-primary); }
    .kartu-ringkas.aksen { border-left-color: var(--fds-accent); }
    .kartu-ringkas .angka { font-size: 1.7rem; font-weight: 700; }
    .hero { background: linear-gradient(135deg, var(--fds-dark), var(--fds-primary) 60%, #1b95b5); color: #fff; }
    .hero .badge-tgl { background: var(--fds-accent); }
    .kartu-acara { border: 0; box-shadow: 0 2px 8px rgba(8,72,92,.1); transition: transform .15s; }
    .kartu-acara:hover { transform: translateY(-3px); }
    .tiket-cetak { border: 2px dashed var(--fds-primary); border-radius: .75rem; background: #fff; }
    .tiket-cetak .kode { font-family: ui-monospace, Consolas, monospace; font-size: 1.5rem; letter-spacing: 2px; color: var(--fds-dark); }
    footer.foot { color: #6c7a80; font-size: .85rem; }
    @media (max-width: 767.98px) { .sidebar { min-height: auto; } }
    @media print {
        .no-print, .sidebar, .topbar, footer.foot, .alert { display: none !important; }
        body { background: #fff; }
        .area-isi { padding: 0 !important; }
        .tiket-cetak { break-inside: avoid; }
    }
</style>
