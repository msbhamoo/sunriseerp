<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful - <?php echo htmlspecialchars($candidate['roll_no']); ?></title>
    <link rel="stylesheet" href="<?php echo base_url('backend/font-awesome/css/font-awesome.min.css'); ?>">
    <style>
        :root {
            --bg-page: #f1f5f9;
            --bg-card: #ffffff;
            --bg-subtle: #f8fafc;
            --bg-accent: #ecfdf5;
            --bg-info: #eff6ff;
            --border-subtle: #e2e8f0;
            --border-info: #bfdbfe;
            --text-main: #0f172a;
            --text-muted: #475569;
            --text-soft: #64748b;
            --brand: #059669;
            --brand-dark: #065f46;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --warn-bg: #fef3c7;
            --warn-text: #92400e;
            --radius-lg: 16px;
            --radius-md: 10px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-block-size: 100dvb;
            background: linear-gradient(180deg, #ecfdf5 0%, var(--bg-page) 240px);
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--text-main);
            padding: clamp(16px, 3vw, 40px) clamp(12px, 3vw, 20px);
            line-height: 1.5;
        }

        .success-shell {
            max-inline-size: 720px;
            margin-inline: auto;
            container: card / inline-size;
        }

        .success-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);
            border: 1px solid var(--border-subtle);
            border-block-start: 6px solid #10b981;
            padding: clamp(20px, 4vw, 40px);
            text-align: center;
        }

        .icon-box {
            inline-size: 68px;
            block-size: 68px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: var(--bg-accent);
            color: #10b981;
            display: grid;
            place-items: center;
            font-size: 36px;
        }

        .page-title {
            margin: 0;
            font-size: clamp(1.375rem, 1.1rem + 1.2vw, 1.875rem);
            font-weight: 800;
            color: var(--brand-dark);
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            margin: 6px 0 0;
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .credentials-panel {
            margin-block: 22px;
            padding: 20px 16px;
            background: var(--bg-subtle);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
        }

        .eyebrow {
            font-size: 0.75rem;
            color: var(--text-soft);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.08em;
        }

        .roll-badge {
            display: inline-block;
            background: var(--bg-accent);
            border: 2px solid #10b981;
            color: #047857;
            font-size: clamp(1.25rem, 1rem + 1.2vw, 1.75rem);
            font-weight: 800;
            padding: 10px 26px;
            border-radius: 999px;
            margin: 12px 0;
            letter-spacing: 0.08em;
            word-break: break-word;
        }

        .pin-row {
            margin-top: 6px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .pin-label {
            font-size: 0.875rem;
            color: var(--text-muted);
            font-weight: 600;
        }

        .pin-badge {
            display: inline-block;
            background: var(--primary);
            color: #ffffff;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            padding: 4px 12px;
            border-radius: 6px;
        }

        .pin-hint {
            margin: 8px 0 0;
            font-size: 0.8125rem;
            color: var(--text-soft);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px 20px;
            background: var(--bg-subtle);
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-md);
            padding: 18px;
            text-align: left;
            margin-block: 20px;
        }

        @container card (inline-size >= 500px) {
            .info-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .info-item {
            min-inline-size: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .info-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-soft);
            font-weight: 700;
        }

        .info-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-main);
            overflow-wrap: anywhere;
        }

        .code-pill {
            display: inline-block;
            background: #e2e8f0;
            color: #0f172a;
            padding: 2px 8px;
            border-radius: 5px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 0.85rem;
        }

        .status-pill {
            display: inline-block;
            background: var(--warn-bg);
            color: var(--warn-text);
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .note-box {
            background: var(--bg-info);
            border: 1px solid var(--border-info);
            border-inline-start: 4px solid var(--primary);
            color: #1e3a8a;
            border-radius: var(--radius-md);
            padding: 14px 16px;
            text-align: left;
            font-size: 0.9rem;
            margin-block: 20px;
        }

        .lookup-box {
            background: var(--bg-info);
            border: 1px solid var(--border-info);
            border-radius: var(--radius-md);
            padding: 18px;
            text-align: left;
            margin-block: 20px;
        }

        .lookup-title {
            margin: 0 0 12px;
            font-size: 1rem;
            font-weight: 700;
            color: #1e40af;
        }

        .lookup-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .lookup-input {
            flex: 1 1 220px;
            min-inline-size: 0;
            min-block-size: 44px;
            padding: 10px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--text-main);
            background: #ffffff;
        }

        .lookup-input:focus {
            outline: 2px solid var(--primary);
            outline-offset: 1px;
            border-color: var(--primary);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-block-size: 44px;
            padding: 10px 18px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 0.9375rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.1s ease;
        }

        .btn:active {
            transform: translateY(1px);
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-success {
            background: var(--brand);
            color: #ffffff;
        }

        .btn-success:hover {
            background: var(--brand-dark);
        }

        .btn-outline {
            background: #ffffff;
            color: var(--text-main);
            border-color: #cbd5e1;
        }

        .btn-outline:hover {
            background: #f8fafc;
        }

        .lookup-submit {
            flex: 0 1 auto;
        }

        .actions-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 24px;
        }

        @container card (inline-size < 480px) {
            .lookup-submit,
            .actions-bar .btn {
                inline-size: 100%;
            }
        }

        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .success-card {
                box-shadow: none;
                border: 1px solid #cbd5e1;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

<main class="success-shell">
    <section class="success-card">
        <div class="icon-box" aria-hidden="true"><i class="fa fa-check-circle"></i></div>
        <h1 class="page-title">Registration Successful!</h1>
        <p class="page-subtitle">Your application for the competition has been received.</p>

        <div class="credentials-panel">
            <div class="eyebrow">Your Registration Roll Number</div>
            <div class="roll-badge"><?php echo htmlspecialchars($candidate['roll_no']); ?></div>
            <?php if (!empty($candidate['password_pin'])) { ?>
                <div class="pin-row">
                    <span class="pin-label">Your 4-Digit Password PIN:</span>
                    <span class="pin-badge"><?php echo htmlspecialchars($candidate['password_pin']); ?></span>
                </div>
                <p class="pin-hint">Use this PIN to log in to your Candidate Portal for sample papers and model tests.</p>
            <?php } ?>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">Candidate Name</span>
                <span class="info-value"><?php echo htmlspecialchars($candidate['firstname']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Exam Title</span>
                <span class="info-value"><?php echo htmlspecialchars($candidate['exam_title']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Exam Code</span>
                <span class="info-value"><span class="code-pill"><?php echo htmlspecialchars($candidate['exam_code']); ?></span></span>
            </div>
            <div class="info-item">
                <span class="info-label">School Name</span>
                <span class="info-value"><?php echo htmlspecialchars($candidate['school_name']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Mobile No</span>
                <span class="info-value"><?php echo htmlspecialchars($candidate['mobile']); ?></span>
            </div>
            <div class="info-item">
                <span class="info-label">Admit Card Status</span>
                <span class="info-value"><span class="status-pill">UNRELEASED / PENDING</span></span>
            </div>
        </div>

        <div class="note-box">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <strong>Important Note:</strong> Admit Cards for <strong><?php echo htmlspecialchars($candidate['exam_title']); ?></strong> have not been released by the administration yet. Please note down your <strong>Roll Number: <?php echo htmlspecialchars($candidate['roll_no']); ?></strong>. Once released, you can download your official Hall Ticket using your Roll Number.
        </div>

        <div class="lookup-box no-print">
            <h2 class="lookup-title"><i class="fa fa-search" aria-hidden="true"></i> Check Admit Card &amp; Result Status</h2>
            <form action="<?php echo site_url('scholarshipregister/check_status'); ?>" method="POST" class="lookup-form">
                <input type="text" name="search_term" class="lookup-input" aria-label="Enter Roll Number or Mobile" placeholder="Enter Roll Number (e.g. <?php echo htmlspecialchars($candidate['roll_no']); ?>) or Mobile" required>
                <button type="submit" class="btn btn-primary lookup-submit"><i class="fa fa-search" aria-hidden="true"></i> Check Status</button>
            </form>
        </div>

        <div class="actions-bar no-print">
            <a href="<?php echo site_url('scholarshipregister/portal'); ?>" class="btn btn-success"><i class="fa fa-dashboard" aria-hidden="true"></i> Go to Candidate Portal</a>
            <button type="button" onclick="window.print()" class="btn btn-outline"><i class="fa fa-print" aria-hidden="true"></i> Print Slip</button>
            <a href="<?php echo site_url('scholarshipregister'); ?>" class="btn btn-primary">Back to Competitions</a>
        </div>
    </section>
</main>

</body>
</html>
