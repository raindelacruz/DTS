<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars(SITENAME, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <?php
    require_once APPROOT . '/models/Notification.php';
    $headerNotificationModel = new Notification();
    $headerNotifications = $headerNotificationModel->getRecentByUser((int) $_SESSION['user_id']);
    $headerUnreadCount = $headerNotificationModel->countUnreadByUser((int) $_SESSION['user_id']);
    $pageFlashMessages = pullAllFlash();

    $currentUrl = $_GET['url'] ?? 'dashboard';
    $currentSection = explode('/', trim($currentUrl, '/'))[0] ?? 'dashboard';
    ?>

    <link href="<?php echo URLROOT; ?>/assets/dts-legacy.css" rel="stylesheet">
    <link href="<?php echo URLROOT; ?>/assets/dts-tokens.css" rel="stylesheet">
    <link href="<?php echo URLROOT; ?>/assets/dts-ui.css" rel="stylesheet">
    <link href="<?php echo URLROOT; ?>/assets/dts-components.css" rel="stylesheet">
    <?php if (in_array($dtsModule ?? '', ['documents', 'dashboard'], true)): ?><link href="<?php echo URLROOT; ?>/assets/dts-documents.css" rel="stylesheet"><?php endif; ?>
    <?php if (!empty($dtsDocumentDetail)): ?><link href="<?php echo URLROOT; ?>/assets/dts-document-details.css" rel="stylesheet"><?php endif; ?>
    <?php if (($dtsModule ?? '') === 'action-slips'): ?><link href="<?php echo URLROOT; ?>/assets/dts-action-slips.css" rel="stylesheet"><?php endif; ?>
    <?php if (($dtsModule ?? '') === 'administration'): ?><link href="<?php echo URLROOT; ?>/assets/dts-administration.css" rel="stylesheet"><?php endif; ?>
    <?php if (($dtsModule ?? '') === 'profile'): ?><link href="<?php echo URLROOT; ?>/assets/dts-profile.css" rel="stylesheet"><?php endif; ?>
</head>
<body class="dts-app <?php echo !empty($enhancedDocumentCreate) ? 'dts-create-page' : ''; ?>">
<a href="#dts-content" class="dts-skip-link">Skip to main content</a>
<div class="app-shell">
    <aside class="app-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
        <div class="mobile-sidebar-head">
            <strong id="appSidebarLabel">Menu</strong>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Close"></button>
        </div>
        <div class="app-sidebar-panel offcanvas-body">
            <nav class="nav flex-column sidebar-nav" id="appNavigation" aria-label="Main navigation">
                <a title="Dashboard" class="sidebar-link <?php echo $currentSection === 'dashboard' ? 'active' : ''; ?>" aria-label="Dashboard"<?php echo $currentSection === 'dashboard' ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/dashboard">
                    <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
                    <span class="sidebar-label">Dashboard</span>
                </a>
                <a title="Documents" class="sidebar-link <?php echo $currentSection === 'documents' && $currentUrl === 'documents' ? 'active' : ''; ?>" aria-label="Documents"<?php echo $currentSection === 'documents' && $currentUrl === 'documents' ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/documents">
                    <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M3 7h6l2-3h10v16H3z"/></svg></span>
                    <span class="sidebar-label">Documents</span>
                </a>
                <a title="Outgoing" class="sidebar-link <?php echo $currentSection === 'documents' && strpos($currentUrl, 'documents/outgoing') === 0 ? 'active' : ''; ?>" aria-label="Outgoing"<?php echo $currentSection === 'documents' && strpos($currentUrl, 'documents/outgoing') === 0 ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/documents/outgoing">
                    <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m3 11 18-8-8 18-2-8zM11 13l10-10"/></svg></span>
                    <span class="sidebar-label">Outgoing</span>
                </a>
                <a title="Incoming" class="sidebar-link <?php echo $currentSection === 'documents' && strpos($currentUrl, 'documents/incoming') === 0 ? 'active' : ''; ?>" aria-label="Incoming"<?php echo $currentSection === 'documents' && strpos($currentUrl, 'documents/incoming') === 0 ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/documents/incoming">
                    <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 4h16v16H4zM8 12l4 4 4-4M12 7v9"/></svg></span>
                    <span class="sidebar-label">Incoming</span>
                </a>
                <a title="Create Document" class="sidebar-link <?php echo $currentSection === 'documents' && strpos($currentUrl, 'documents/create') === 0 ? 'active' : ''; ?>" aria-label="Create Document"<?php echo $currentSection === 'documents' && strpos($currentUrl, 'documents/create') === 0 ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/documents/create">
                    <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14 3H5v18h14v-9M9 8h4M9 12h3M18 2v6M15 5h6"/></svg></span>
                    <span class="sidebar-label">Create Document</span>
                </a>
                <a title="Department Action Slip" class="sidebar-link <?php echo $currentSection === 'actionSlips' ? 'active' : ''; ?>" aria-label="Department Action Slip"<?php echo $currentSection === 'actionSlips' ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/actionSlips">
                    <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M8 4H5v17h14V4h-3M8 3h8v4H8zM8 12h8M8 16h6"/></svg></span>
                    <span class="sidebar-label">Department Action Slip</span>
                </a>
                <a title="My Profile" class="sidebar-link <?php echo $currentSection === 'users' && strpos($currentUrl, 'users/profile') === 0 ? 'active' : ''; ?>" aria-label="My Profile"<?php echo $currentSection === 'users' && strpos($currentUrl, 'users/profile') === 0 ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/users/profile">
                    <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg></span>
                    <span class="sidebar-label">My Profile</span>
                </a>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a title="Department Management" class="sidebar-link <?php echo $currentSection === 'departments' ? 'active' : ''; ?>" aria-label="Department Management"<?php echo $currentSection === 'departments' ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/departments">
                        <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 21V3h16v18M8 7h2M14 7h2M8 11h2M14 11h2M10 21v-5h4v5"/></svg></span>
                        <span class="sidebar-label">Department Management</span>
                    </a>
                    <a title="User Management" class="sidebar-link <?php echo $currentSection === 'users' && $currentUrl === 'users' ? 'active' : ''; ?>" aria-label="User Management"<?php echo $currentSection === 'users' && $currentUrl === 'users' ? ' aria-current="page"' : ''; ?> href="<?php echo URLROOT; ?>/users">
                        <span class="sidebar-icon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="9" cy="8" r="3"/><path d="M2 21v-3a7 7 0 0 1 14 0v3M17 5a3 3 0 0 1 0 6M22 21v-3a7 7 0 0 0-4-6"/></svg></span>
                        <span class="sidebar-label">User Management</span>
                    </a>
                <?php endif; ?>
            </nav>
            <button type="button" class="sidebar-collapse d-none d-lg-flex" data-dts-sidebar-toggle aria-controls="appNavigation" aria-expanded="true" aria-label="Collapse navigation" title="Collapse navigation">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m14 6-6 6 6 6"/></svg>
                <span class="sidebar-collapse-label">Collapse navigation</span>
            </button>
            <div class="mobile-sidebar-account">
                <div class="user-chip">
                    <span class="user-avatar"><?php echo htmlspecialchars(strtoupper(substr(trim($_SESSION['fullname']), 0, 1)), ENT_QUOTES, 'UTF-8'); ?></span>
                    <div>
                        <div class="fw-bold"><?php echo htmlspecialchars($_SESSION['fullname']); ?></div>
                        <div class="small text-muted"><?php echo htmlspecialchars(ucfirst($_SESSION['role'] ?? 'user')); ?></div>
                    </div>
                </div>
                <div class="mobile-sidebar-actions">
                    <a href="<?php echo URLROOT; ?>/users/profile" class="btn btn-outline-secondary">Profile</a>
                    <form action="<?php echo URLROOT; ?>/auth/logout" method="POST">
                        <?php echo csrfInput(); ?>
                        <button type="submit" class="btn btn-outline-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <main class="app-main">
        <div class="topbar">
            <button class="mobile-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#appSidebar" aria-controls="appSidebar" aria-label="Open menu">
                <span></span>
            </button>
            <div class="topbar-brand">
                <img src="<?php echo URLROOT; ?>/assets/logo-nfa-da.jpg" alt="NFA Logo">
                <h2><?php echo SITENAME; ?></h2>
            </div>
            <div class="topbar-user">
                <div class="dropdown">
                    <a href="#" aria-label="Notifications" class="notification-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M15 17h5l-1.4-1.4a2 2 0 0 1-.6-1.4V11a6 6 0 1 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"></path>
                            <path d="M10 17a2 2 0 0 0 4 0"></path>
                        </svg>
                        <?php if ($headerUnreadCount > 0): ?>
                            <span class="notification-badge"><?php echo $headerUnreadCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end notification-menu">
                        <div class="notification-head">
                            <strong>Notifications</strong>
                            <?php if ($headerUnreadCount > 0): ?>
                                <form action="<?php echo URLROOT; ?>/notifications/readAll" method="POST">
                                    <?php echo csrfInput(); ?>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Mark all read</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($headerNotifications)): ?>
                            <?php foreach ($headerNotifications as $notification): ?>
                                <?php $target = !empty($notification['link']) ? (URLROOT . $notification['link']) : (URLROOT . '/dashboard'); ?>
                                <a href="<?php echo URLROOT; ?>/notifications/read/<?php echo $notification['id']; ?>?redirect=<?php echo urlencode($target); ?>" class="notification-item <?php echo ((int) $notification['is_read'] === 0) ? 'unread' : ''; ?>">
                                    <div class="notification-title"><?php echo htmlspecialchars($notification['title']); ?></div>
                                    <div class="notification-message"><?php echo htmlspecialchars($notification['message']); ?></div>
                                    <div class="notification-time"><?php echo htmlspecialchars(date('M d, Y h:i A', strtotime($notification['created_at']))); ?></div>
                                </a>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="p-3 text-muted small">No notifications.</div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="user-chip">
                    <span class="user-avatar"><?php echo htmlspecialchars(strtoupper(substr(trim($_SESSION['fullname']), 0, 1)), ENT_QUOTES, 'UTF-8'); ?></span>
                    <div>
                        <div class="fw-bold"><?php echo htmlspecialchars($_SESSION['fullname']); ?></div>
                        <div class="small text-muted"><?php echo htmlspecialchars(ucfirst($_SESSION['role'] ?? 'user')); ?></div>
                    </div>
                </div>
                <a href="<?php echo URLROOT; ?>/users/profile" class="btn btn-outline-secondary">Profile</a>
                <form action="<?php echo URLROOT; ?>/auth/logout" method="POST" class="d-inline">
                    <?php echo csrfInput(); ?>
                    <button type="submit" class="btn btn-outline-danger">Logout</button>
                </form>
            </div>
        </div>

        <div class="content-frame" id="dts-content" tabindex="-1">
            <?php foreach ($pageFlashMessages as $flashMessage): ?>
                <?php if (!empty($flashMessage['message'])): ?>
                    <div role="<?php echo ($flashMessage['type'] ?? 'success') === 'error' ? 'alert' : 'status'; ?>" class="alert alert-<?php echo ($flashMessage['type'] ?? 'success') === 'error' ? 'danger' : 'success'; ?> app-card border-0 mb-4">
                        <?php echo htmlspecialchars($flashMessage['message']); ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
