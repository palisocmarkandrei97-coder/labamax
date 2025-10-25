@extends('layouts.app')

@section('title', 'Transactions')

@section('content')
<style>
    .transactions-container {
        max-width: 100%;
        margin: 0 auto;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    .transactions-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 32px;
        border-radius: 20px;
        margin-bottom: 32px;
        box-shadow: 0 8px 32px rgba(102, 126, 234, 0.3);
    }

    .transactions-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 12px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .transactions-header p {
        font-size: 1.1rem;
        opacity: 0.9;
        font-weight: 400;
    }

    .transaction-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        overflow: hidden;
        backdrop-filter: blur(20px);
    }

    .new-transaction {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
    }

    .new-transaction a {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 12px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .new-transaction a:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
        color: white;
        text-decoration: none;
    }

    .alert-message {
        margin: 16px 32px;
        padding: 16px 24px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .alert-message.success {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
        border: 1px solid #86efac;
    }

    .alert-message.error {
        background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .status-tabs {
        display: flex;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .status-tabs li {
        flex: 1;
    }

    .status-tabs a {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 24px;
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        position: relative;
        gap: 8px;
    }

    .status-tabs a:hover {
        color: #1a202c;
        background: rgba(255, 255, 255, 0.5);
    }

    .status-tabs li.active a {
        color: #667eea;
        background: white;
        box-shadow: 0 -4px 12px rgba(102, 126, 234, 0.1);
    }

    .status-tabs li.active a::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .notification-badge {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        font-size: 0.8rem;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 12px;
        min-width: 20px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }

    .filter-form > div {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .filter-form label {
        font-weight: 600;
        color: #374151;
        font-size: 0.9rem;
    }

    .filter-form input,
    .filter-form select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: white;
    }

    .filter-form input:focus,
    .filter-form select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        outline: none;
    }

    .filter-form button {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .filter-form button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
    }

    .filter-form a {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #64748b;
        border: 2px solid #e2e8f0;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .filter-form a:hover {
        background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e0 100%);
        color: #374151;
        text-decoration: none;
    }

    .export-button {
        padding: 20px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
    }

    .export-button button {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .export-button button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
    }

    #transactions-table-wrapper {
        overflow-x: auto;
        padding: 0;
    }

    #transactionsTable {
        width: 100%;
        border-collapse: collapse;
        background: white;
        font-size: 0.9rem;
    }

    #transactionsTable thead {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    #transactionsTable th {
        padding: 20px 16px;
        text-align: left;
        font-weight: 700;
        color: #374151;
        border-bottom: 2px solid #e2e8f0;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }

    /* Make Service (4), Branch (7), Service Status (9), and Date (15) columns wider for readability */
    #transactionsTable th:nth-child(4),
    #transactionsTable th:nth-child(7),
    #transactionsTable th:nth-child(9),
    #transactionsTable th:nth-child(15) {
        min-width: 220px;
        width: 220px;
    }

    #transactionsTable td {
        padding: 16px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-weight: 500;
    }

    #transactionsTable td:nth-child(4),
    #transactionsTable td:nth-child(7),
    #transactionsTable td:nth-child(9),
    #transactionsTable td:nth-child(15) {
        min-width: 220px;
        width: 220px;
    }

    /* Make Actions column roomier for more buttons */
    #transactionsTable th:nth-child(16),
    #transactionsTable td:nth-child(16) {
        min-width: 280px;
        width: 280px;
    }


    .view-transaction {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        display: inline-block;
        margin-right: 8px;
    }

    .view-transaction:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        color: white;
        text-decoration: none;
    }

    .action-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .action-buttons a,
    .action-buttons button {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .action-buttons a.edit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .action-buttons a.complaints {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .action-buttons button.start {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .action-buttons button.finish {
        background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        color: white;
    }

    .action-buttons button.pickup {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        color: white;
    }

    .action-buttons button.deliver {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
    }

    .action-buttons button.cancel {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .action-buttons a:hover,
    .action-buttons button:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 100px;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .status-badge::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        opacity: 0.8;
    }

    .status-badge:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .status-pending {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #d97706;
        border: 1px solid #fbbf24;
    }

    .status-finished {
        background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
        color: #166534;
        border: 1px solid #86efac;
    }

    .status-pickedup {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        border: 1px solid #93c5fd;
    }

    .status-delivered {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #3730a3;
        border: 1px solid #a5b4fc;
    }

    .status-canceled {
        background: linear-gradient(135deg, #fef2f2 0%, #fecaca 100%);
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    /* Canceled row styling */
    .tr-canceled {
        background: linear-gradient(135deg, #fff5f5 0%, #fee2e2 100%);
        color: #991b1b;
    }
    .tr-canceled td { color: #6b0b0b; }

    /* Finished row styling */
    .tr-finished {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        color: #065f46;
    }
    .tr-finished td { color: #064e3b; }

    /* Pending row styling */
    .tr-pending {
        background: linear-gradient(135deg, #fff9eb 0%, #fef3c7 100%);
        color: #92400e;
    }
    .tr-pending td { color: #78350f; }

    .pagination {
        padding: 24px 32px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-top: 1px solid #e2e8f0;
        display: block;
    }

    /* Professional Pagination Styling */
    .pagination .pagination {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 8px;
        align-items: center;
    }

    .pagination .pagination li {
        margin: 0;
    }

    .pagination .pagination a,
    .pagination .pagination span {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 8px 12px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .pagination .pagination a {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        color: #64748b;
        border-color: #e2e8f0;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .pagination .pagination a:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .pagination .pagination .active span {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .pagination .pagination .disabled span {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #94a3b8;
        border-color: #e2e8f0;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination .pagination .disabled a {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #94a3b8;
        border-color: #e2e8f0;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination .pagination .disabled a:hover {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #94a3b8;
        border-color: #e2e8f0;
        transform: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    /* Pagination Info */
    .pagination-info {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
        color: #64748b;
        font-weight: 500;
        font-size: 0.9rem;
    }

    /* Pagination body layout to ensure results count is visible alongside links */
    .pagination .pagination-body {
        display: flex;
        align-items: center;
        gap: 16px;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .pagination .pagination-links {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1 1 auto;
        min-width: 220px;
    }

    .pagination-info .results-count {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
    }

    /* Pagination Navigation */
    .pagination-nav {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pagination-nav .nav-button {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        color: #64748b;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .pagination-nav .nav-button:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        text-decoration: none;
    }

    .pagination-nav .nav-button.disabled {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #94a3b8;
        border-color: #e2e8f0;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .pagination-nav .nav-button.disabled:hover {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #94a3b8;
        border-color: #e2e8f0;
        transform: none;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    /* Mobile Pagination */
    @media (max-width: 768px) {
        .pagination {
            padding: 16px;
        }

        .pagination .pagination {
            gap: 4px;
        }

        .pagination .pagination a,
        .pagination .pagination span {
            min-width: 36px;
            height: 36px;
            padding: 6px 8px;
            font-size: 0.8rem;
        }

        .pagination-info {
            flex-direction: column;
            gap: 8px;
            text-align: center;
        }

        .pagination-nav {
            flex-direction: column;
            gap: 8px;
        }

        .pagination-nav .nav-button {
            width: 100%;
            justify-content: center;
        }
    }

    .no-transactions {
        text-align: center;
        padding: 60px 32px;
        color: #64748b;
        font-size: 1.1rem;
        font-weight: 500;
    }

    /* Highlight pending transactions for easy visibility */
    .tr-pending {
        background: linear-gradient(135deg, #f8e2c7ff 0%, #fff1e6 100%);
    }

    #transactionModal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(5px);
    }

    .modal-content {
        background: white;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        max-width: 600px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
    }

    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 24px 32px;
        border-radius: 20px 20px 0 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .modal-header h5 {
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
    }

    .modal-header button {
        background: none;
        border: none;
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 8px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .modal-header button:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .modal-body {
        padding: 32px;
    }

    /* Additional modal and interaction styles */
    .modal-backdrop {
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(5px);
    }

    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .btn-loading {
        position: relative;
        pointer-events: none;
    }

    .btn-loading::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 16px;
        height: 16px;
        border: 2px solid transparent;
        border-top: 2px solid currentColor;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    .status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-indicator::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
    }

    .table-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }

    .table-actions .btn {
        padding: 4px 8px;
        font-size: 0.75rem;
        border-radius: 4px;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .table-actions .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    }

    .table-actions .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .table-actions .btn-success {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
    }

    .table-actions .btn-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .table-actions .btn-danger {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .table-actions .btn-info {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        color: white;
    }

    .table-actions .btn-secondary {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
    }

    @media (max-width: 768px) {
        .transactions-container {
            padding: 16px;
        }

        .transactions-header {
            padding: 24px;
        }

        .transactions-header h1 {
            font-size: 2rem;
        }

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .status-tabs {
            flex-wrap: wrap;
        }

        .status-tabs li {
            flex: 1 1 50%;
        }

        #transactionsTable {
            font-size: 0.8rem;
        }

        #transactionsTable th,
        #transactionsTable td {
            padding: 12px 8px;
        }

        .table-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .table-actions .btn {
            width: 100%;
            justify-content: center;
            margin-bottom: 4px;
        }
    }
</style>

<div class="transactions-container">
    <!-- Transactions Header -->
    <div class="transactions-header">
        <h1>Transactions</h1>
        <p>Manage and track all your laundry transactions efficiently</p>
    </div>

    <div class="transaction-wrapper @if(auth()->user()->role === 'staff') staff-view @endif">
        {{-- Staff: Create new transaction --}}
        @if (auth()->user()->role === 'staff')
            <div class="new-transaction">
                <a href="{{ route('transactions.create') }}">
                    <i class="bi bi-plus-circle-fill"></i> New Transaction
                </a>
            </div>
        @endif

        {{-- Success / Error messages --}}
        @foreach (['success', 'error'] as $msg)
            @if (session($msg))
                <div class="alert-message {{ $msg }}">
                    <i class="bi bi-{{ $msg === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill' }}"></i>
                    {{ session($msg) }}
                </div>
            @endif
        @endforeach

        @php
            $statuses = [
                '' => 'All',
                'Pending' => 'Pending',
                'Finished' => 'Finished',
                'Picked Up' => 'Picked Up',
                'Delivered' => 'Delivered',
                'Canceled' => 'Canceled',
            ];
            $currentStatus = request('status') ?? '';
        @endphp

        {{-- Status Tabs --}}
        <ul class="status-tabs">
            @foreach ($statuses as $status => $label)
                @php
                    $badgeCount = 0;
                    if ($status === 'Pending') $badgeCount = $pendingCount ?? 0;
                    elseif ($status === 'Finished') $badgeCount = $finishedCount ?? 0;
                @endphp
                <li class="{{ $currentStatus === $status ? 'active' : '' }}">
                    <a href="#" data-status="{{ $status }}">
                        {{ $label }}
                        @if($badgeCount > 0)
                            <span class="notification-badge">{{ $badgeCount }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        {{-- Filters --}}
        <form method="GET" action="{{ route('transactions.index') }}" class="filter-form">
            <div>
                <label><i class="bi bi-calendar-event"></i> From Date:</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}">
            </div>
            <div>
                <label><i class="bi bi-calendar-check"></i> To Date:</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}">
            </div>
            @if(auth()->user()->role === 'admin')
                <div>
                    <label><i class="bi bi-building"></i> Branch:</label>
                    <select name="branch_id">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div>
                <button type="submit"><i class="bi bi-funnel"></i> Apply Filters</button>
                <a href="{{ route('transactions.index') }}"><i class="bi bi-arrow-clockwise"></i> Clear</a>
            </div>
            @if($currentStatus !== '')
                <input type="hidden" name="status" value="{{ $currentStatus }}">
            @endif
        </form>

        {{-- Transaction Table --}}
        @if($transactions->isNotEmpty())
            <div class="export-button">
                <button id="exportExcel">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </button>
            </div>

            <div id="transactions-table-wrapper">
                <table id="transactionsTable" width="100%">
                    <thead>
                        <tr>
                            <th><i class="bi bi-hash"></i> #</th>
                            <th><i class="bi bi-person"></i> Customer</th>
                            <th><i class="bi bi-telephone"></i> Phone</th>
                            <th><i class="bi bi-tools"></i> Service</th>
                            <th><i class="bi bi-box"></i> Batches</th>
                            <th><i class="bi bi-currency-dollar"></i> Amount</th>
                            <th><i class="bi bi-building"></i> Branch</th>
                            <th><i class="bi bi-circle-fill"></i> Status</th>
                            <th><i class="bi bi-gear"></i> Service Status</th>
                            <th><i class="bi bi-calendar-event"></i> Scheduled Pickup</th>
                            <th><i class="bi bi-check-circle"></i> Actual Pickup</th>
                            <th><i class="bi bi-truck"></i> Scheduled Delivery</th>
                            <th><i class="bi bi-check2-circle"></i> Actual Delivery</th>
                            <th><i class="bi bi-exclamation-triangle"></i> Complaints</th>
                            <th><i class="bi bi-calendar"></i> Date</th>
                            <th><i class="bi bi-gear-fill"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $transaction)
                            @php
                                $pendingComplaints = $transaction->complaints()->where('status', 'Pending')->count();
                                $totalComplaints = $transaction->complaints()->count();
                                // Determine row class based on status or washing_status (case-insensitive)
                                $rowClass = '';
                                $status = strtolower(trim((string) $transaction->status));
                                $wash = strtolower(trim((string) $transaction->washing_status));

                                // Priority: canceled > finished > pending
                                if ($status === 'canceled' || $wash === 'canceled') {
                                    $rowClass = 'tr-canceled';
                                } elseif ($status === 'finished' || $wash === 'finished') {
                                    $rowClass = 'tr-finished';
                                } elseif ($status === 'pending' || $wash === 'pending') {
                                    $rowClass = 'tr-pending';
                                }
                            @endphp
                            <tr class="{{ $rowClass }}" data-href="{{ route('transactions.show', $transaction->id) }}" data-id="{{ $transaction->id }}">
                                <td>{{ $transaction->id }}</td>
                                <td>{{ $transaction->customer_name ?? 'Unknown' }}</td>
                                <td>{{ $transaction->customer->phone ?? 'N/A' }}</td>
                                <td>{{ $transaction->serviceType->name ?? 'N/A' }}</td>
                                <td>{{ $transaction->batches }}</td>
                                <td>
                                    @php
                                        $branch = $transaction->branch;
                                        $discountPercent = ($branch && $branch->discount_enabled && $branch->discount_percent > 0) ? $branch->discount_percent : 0;
                                        $originalAmount = $transaction->getOriginal('amount') ?? $transaction->amount;
                                        $discounted = false;
                                        $discountedAmount = $transaction->amount;
                                        if ($discountPercent > 0 && $transaction->amount < $originalAmount) {
                                            $discounted = true;
                                        }
                                    @endphp
                                    @if($discounted)
                                        <span>₱{{ number_format($originalAmount, 2) }} → ₱{{ number_format($discountedAmount, 2) }}</span>
                                        ({{ $discountPercent }}% off)
                                    @else
                                        ₱{{ number_format($transaction->amount, 2) }}
                                    @endif
                                </td>
                                <td>{{ $transaction->branch->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="status-badge status-{{ strtolower(str_replace(' ', '', $transaction->status)) }}">
                                        {{ $transaction->status }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ strtolower(str_replace(' ', '', $transaction->washing_status)) }}">
                                        {{ $transaction->washing_status }}
                                    </span>
                                </td>
                                <td>{{ $transaction->pickup_date ? $transaction->pickup_date->format('M d, Y h:i A') : 'N/A' }}</td>
                                <td>{{ $transaction->actual_pickup_date ? $transaction->actual_pickup_date->format('M d, Y h:i A') : 'N/A' }}</td>
                                <td>{{ $transaction->delivery_date ? $transaction->delivery_date->format('M d, Y h:i A') : 'N/A' }}</td>
                                <td>{{ $transaction->actual_delivery_date ? $transaction->actual_delivery_date->format('M d, Y h:i A') : 'N/A' }}</td>
                                <td>
                                    @if($totalComplaints > 0)
                                        {{ $totalComplaints }} Complaint{{ $totalComplaints > 1 ? 's' : '' }}
                                    @else
                                        None
                                    @endif
                                </td>
                                <td>{{ $transaction->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a href="javascript:void(0);" class="btn btn-primary view-transaction" data-id="{{ $transaction->id }}">
                                            <i class="bi bi-eye"></i> View
                                        </a>

                                        {{-- Complaints --}}
                                        @if($totalComplaints > 0)
                                            @php
                                                $firstPendingComplaint = $transaction->complaints()->where('status', 'Pending')->first();
                                            @endphp
                                            @if($firstPendingComplaint && (auth()->user()->role === 'admin' || auth()->user()->role === 'admin_assistant'))
                                                <a href="{{ route('complaints.respond', [$transaction->id, $firstPendingComplaint->id]) }}" class="btn btn-warning">
                                                    <i class="bi bi-chat-dots"></i> Respond ({{ $pendingComplaints }})
                                                </a>
                                            @else
                                                <a href="{{ route('transactions.complaints', $transaction->id) }}" class="btn btn-danger">
                                                    <i class="bi bi-exclamation-triangle"></i> Complaints ({{ $totalComplaints }})
                                                </a>
                                            @endif
                                        @endif

                                        {{-- Staff Actions --}}
                                        @if(auth()->user()->role === 'staff' && $transaction->branch_id === auth()->user()->branch_id)
                                            @if(in_array($transaction->status, ['Pending', 'Picked Up', 'Delivered']))
                                                @if(is_null($transaction->actual_pickup_date) && is_null($transaction->actual_delivery_date))
                                                    <a href="{{ route('transactions.edit', $transaction->id) }}" class="btn btn-warning">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </a>
                                                @endif
                                            @endif

                                            @if(in_array($transaction->status, ['Pending', 'Picked Up', 'Delivered']))
                                                @if($transaction->washing_status === 'Not Started')
                                                    <form action="{{ route('transactions.startWashing', $transaction->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="bi bi-play-circle"></i> Start Service
                                                        </button>
                                                    </form>
                                                @elseif($transaction->washing_status === 'In Progress')
                                                    <form action="{{ route('transactions.finish', $transaction->id) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="btn btn-info">
                                                            <i class="bi bi-check-circle"></i> Finish Service
                                                        </button>
                                                    </form>
                                                @elseif($transaction->washing_status === 'Finished')
                                                    @if($transaction->transaction_type === 'pickup' && !$transaction->actual_pickup_date)
                                                        <form action="{{ route('transactions.markPickedUp', $transaction->id) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-secondary">
                                                                <i class="bi bi-box-arrow-up"></i> Mark as Picked Up
                                                            </button>
                                                        </form>
                                                    @elseif($transaction->transaction_type === 'delivery' && !$transaction->actual_delivery_date)
                                                        <form action="{{ route('transactions.markDelivered', $transaction->id) }}" method="POST" style="display: inline;">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="btn btn-info">
                                                                <i class="bi bi-truck"></i> Mark as Delivered
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endif
                                            @endif

                                            @if(
                                                is_null($transaction->actual_pickup_date)
                                                && is_null($transaction->actual_delivery_date)
                                                && $transaction->status !== 'Canceled'
                                                && $transaction->status !== 'Picked Up'
                                                && $transaction->status !== 'Delivered'
                                                && $transaction->washing_status === 'Not Started'
                                            )
                                                <form action="{{ route('transactions.cancel', $transaction->id) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Cancel transaction?')">
                                                        <i class="bi bi-x-circle"></i> Cancel
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pagination">
                <div class="pagination-body">
                    <div class="pagination-info">
                        <div class="results-count">
                            <i class="bi bi-list-ul"></i>
                            Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} results
                        </div>
                    </div>

                    <div class="pagination-links">
                        {{ $transactions->appends(request()->except('page'))->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        @else
            <div class="no-transactions">
                No transactions found.
            </div>
        @endif
    </div>
</div>

{{-- Modal Replacement --}}
<div id="transactionModal" style="display:none; position:fixed; inset:0; background: rgba(0,0,0,0.45); align-items:center; justify-content:center; z-index:9999;">
    <div class="modal-content" style="background:white; border-radius:12px; width:90%; max-width:1100px; max-height:90vh; overflow:auto; box-shadow:0 20px 60px rgba(0,0,0,0.3);">
        <div class="modal-header" style="display:flex; justify-content:space-between; align-items:center; padding:12px 20px; border-bottom:1px solid #e2e8f0;">
            <h5 style="margin:0;">Transaction Details</h5>
            <button type="button" id="closeModal" style="background:transparent; border:none; font-size:1.1rem; cursor:pointer;">✖</button>
        </div>
        <div class="modal-body" id="transactionModalBody" style="padding:16px;">
            <p>Loading details...</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status tab functionality
    const statusTabs = document.querySelectorAll('.status-tabs a');
    statusTabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            e.preventDefault();
            const status = this.getAttribute('data-status');
            const currentUrl = new URL(window.location);
            
            if (status === '') {
                currentUrl.searchParams.delete('status');
            } else {
                currentUrl.searchParams.set('status', status);
            }
            
            window.location.href = currentUrl.toString();
        });
    });

    // Export Excel functionality
    const exportBtn = document.getElementById('exportExcel');
    if (exportBtn) {
        exportBtn.addEventListener('click', function() {
            const currentUrl = new URL(window.location);
            currentUrl.pathname = currentUrl.pathname.replace('/transactions', '/transactions/export');
            
            // Add loading state
            this.innerHTML = '<i class="bi bi-hourglass-split"></i> Exporting...';
            this.disabled = true;
            
            // Create a temporary link to download
            const link = document.createElement('a');
            link.href = currentUrl.toString();
            link.download = 'transactions.xlsx';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            // Reset button after a delay
            setTimeout(() => {
                this.innerHTML = '<i class="bi bi-file-earmark-excel"></i> Export Excel';
                this.disabled = false;
            }, 2000);
        });
    }

    // Transaction modal functionality
    const viewButtons = document.querySelectorAll('.view-transaction');
    const modal = document.getElementById('transactionModal');
    const closeModal = document.getElementById('closeModal');
    const modalBody = document.getElementById('transactionModalBody');
    // Safe CSRF token access (fallback to any hidden input[name="_token"]) to avoid runtime errors
    const _csrfMeta = document.querySelector("meta[name='csrf-token']");
    const _csrfInput = document.querySelector('input[name="_token"]');
    const CSRF_TOKEN = _csrfMeta ? _csrfMeta.content : (_csrfInput ? _csrfInput.value : '');

    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const transactionId = this.getAttribute('data-id');
            loadTransactionDetails(transactionId);
        });
    });

    if (closeModal) {
        closeModal.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }

    // Close modal when clicking outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.style.display !== 'none') {
            modal.style.display = 'none';
        }
    });

    // Load transaction details function
    function loadTransactionDetails(transactionId) {
        modalBody.innerHTML = '<div style="text-align: center; padding: 40px;"><i class="bi bi-hourglass-split" style="font-size: 2rem; color: #667eea;"></i><p>Loading transaction details...</p></div>';
        modal.style.display = 'flex';

        fetch(`/transactions/${transactionId}/details`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            displayTransactionDetails(data);
        })
        .catch(error => {
            console.error('Error loading transaction details:', error);
            modalBody.innerHTML = `
                <div style="text-align: center; padding: 40px; color: #dc2626;">
                    <i class="bi bi-exclamation-triangle" style="font-size: 2rem;"></i>
                    <p>Error loading transaction details. Please try again.</p>
                    <button onclick="this.parentElement.parentElement.style.display='none'" 
                            style="background: #667eea; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer;">
                        Close
                    </button>
                </div>
            `;
        });
    }

    // Display transaction details in modal
    function displayTransactionDetails(data) {
        const t = data.transaction;
        const complaintsHtml = (t.complaints && t.complaints.length) ? t.complaints.map(c => `
            <div style="background: #f8fafc; padding: 12px; border-radius: 8px; margin-bottom: 8px; text-align:left;">
                <strong>${c.status}</strong> - ${c.description}
                <br><small style="color: #64748b;">${c.created_at}</small>
            </div>
        `).join('') : '';

        const additionalItemsHtml = (t.additional_inventory_items && t.additional_inventory_items.length) ? t.additional_inventory_items.map(i => `
            <div style="padding:8px 0;">${i.name} - ${i.quantity || ''} ${i.unit || ''}</div>
        `).join('') : '<div style="color:#64748b;">None</div>';

        const additionalServicesHtml = (t.additional_services && t.additional_services.length) ? t.additional_services.map(s => `
            <div style="padding:8px 0;">${s.service_type_name || 'Service'} - ₱${parseFloat(s.price || 0).toFixed(2)}${s.note ? ' (' + s.note + ')' : ''}</div>
        `).join('') : '<div style="color:#64748b;">None</div>';

        // Improved modal layout: header with status/amount, two-column cards, and clear action area
        modalBody.innerHTML = `
            <div style="padding:20px; max-width:1000px;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:16px;">
                    <div>
                        <h4 style="margin:0 0 6px 0; font-size:1.1rem;">Transaction #${t.id}</h4>
                        <div style="color:#64748b; font-size:0.95rem;">${t.transaction_type ? (t.transaction_type.charAt(0).toUpperCase() + t.transaction_type.slice(1)) : ''} • ${t.created_at || ''}</div>
                    </div>
                    <div style="text-align:right;">
                        <div style="display:flex; align-items:center; gap:12px; justify-content:flex-end;">
                            <div style="font-weight:800; font-size:1.25rem; color:#0f172a;">₱${parseFloat(t.amount || 0).toFixed(2)}</div>
                            <div style="padding:6px 10px; border-radius:999px; background:#eef2ff; color:#3730a3; font-weight:700; text-transform:uppercase; font-size:0.8rem;">${t.status || ''}</div>
                        </div>
                        <div style="margin-top:8px;"><a href="${t.history_url}" style="color:#667eea; font-weight:600; text-decoration:none;">View History</a></div>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:16px;">
                    <div style="background:#fff; border-radius:12px; padding:14px; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
                        <h6 style="margin:0 0 8px 0; font-size:0.95rem;">Customer</h6>
                        <div style="font-weight:700; font-size:1rem; color:#0f172a;">${t.customer_name || 'Unknown'}</div>
                        <div style="color:#64748b; margin-top:6px;">${t.customer_phone || ''} ${t.customer_email ? '• ' + t.customer_email : ''}</div>
                        <div style="color:#64748b; margin-top:6px;">${t.detergent ? 'Detergent: ' + t.detergent : ''}</div>
                        <div style="margin-top:8px; color:#374151;">${t.customer_address || '<span style="color:#64748b;">(none)</span>'}</div>
                    </div>
                    <div style="background:#fff; border-radius:12px; padding:14px; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
                        <h6 style="margin:0 0 8px 0; font-size:0.95rem;">Branch & Service</h6>
                        <div style="font-weight:700; color:#0f172a;">${t.branch_name || 'N/A'} • ${t.service_type || 'N/A'}</div>
                        <div style="margin-top:8px;"><strong>Batches:</strong> ${t.batches || 'N/A'}</div>
                        <div style="margin-top:6px;"><strong>Washing:</strong> ${t.washing_status || '—'}</div>
                    </div>
                </div>

                <div style="background:#fff; border-radius:12px; padding:14px; box-shadow:0 6px 18px rgba(15,23,42,0.04); margin-bottom:12px;">
                    <h6 style="margin:0 0 6px 0; font-size:0.95rem;">Notes</h6>
                    <div style="color:#374151; margin-top:6px;">${t.customer_description || '<span style="color:#64748b;">(none)</span>'}</div>
                </div>

                <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:12px; margin-bottom:12px;">
                    <div style="background:#fff; border-radius:12px; padding:12px; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
                        <strong>Pickup</strong>
                        <div style="color:#64748b; margin-top:6px;">Scheduled: ${t.pickup_date || 'Not scheduled'}</div>
                        <div style="color:#64748b; margin-top:4px;">Actual: ${t.actual_pickup_date || 'Not completed'}</div>
                    </div>
                    <div style="background:#fff; border-radius:12px; padding:12px; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
                        <strong>Delivery</strong>
                        <div style="color:#64748b; margin-top:6px;">Scheduled: ${t.delivery_date || 'Not scheduled'}</div>
                        <div style="color:#64748b; margin-top:4px;">Actual: ${t.actual_delivery_date || 'Not completed'}</div>
                    </div>
                    <div style="background:#fff; border-radius:12px; padding:12px; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
                        <strong>Users</strong>
                        <div style="color:#64748b; margin-top:6px;">Started by: ${t.started_by || '—'}</div>
                        <div style="color:#64748b; margin-top:4px;">Finished by: ${t.finished_by || '—'}</div>
                    </div>
                </div>

                <!-- Additional services and items -->
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:12px;">
                    <div style="background:#fff; border-radius:12px; padding:14px; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
                        <h6 style="margin:0 0 8px 0; font-size:0.95rem;">Additional Services</h6>
                        <div id="additionalServicesContainer" style="margin-top:8px;">${additionalServicesHtml}</div>
                    </div>
                    <div style="background:#fff; border-radius:12px; padding:14px; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
                        <h6 style="margin:0 0 8px 0; font-size:0.95rem;">Additional Items</h6>
                        <div id="additionalItemsContainer" style="margin-top:8px;">${additionalItemsHtml}</div>
                    </div>
                </div>
                    <button id="modalCloseBtn" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 700;">
                        <i class="bi bi-x-circle"></i> Close
                    </button>
                </div>
            </div>
        `;

        // Attach AJAX handlers after DOM insertion
        const startBtn = document.getElementById('ajaxStartBtn');
        const finishBtn = document.getElementById('ajaxFinishBtn');
        const modalCloseBtn = document.getElementById('modalCloseBtn');

        if (modalCloseBtn) {
            modalCloseBtn.addEventListener('click', function() {
                modal.style.display = 'none';
            });
        }

        if (startBtn) {
            startBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const url = `/transactions/${t.id}/start-washing`;
                startBtn.disabled = true;
                startBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Starting...';

                fetch(url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-HTTP-Method-Override': 'PATCH',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                .then(res => {
                    if (!res.ok) {
                        // try to parse JSON error, otherwise text
                        return res.text().then(txt => { throw { status: res.status, body: txt }; });
                    }
                    return res.json();
                })
                .then(json => {
                    if (json && json.transaction) {
                        t.washing_status = json.transaction.washing_status || 'In Progress';
                        t.started_by = json.transaction.started_by || t.started_by;
                        displayTransactionDetails({ transaction: t });
                    } else {
                        alert(json.message || 'Started');
                        window.location.reload();
                    }
                })
                .catch(err => {
                    console.error('Start error', err);
                    let msg = 'Failed to start service.';
                    if (err && err.body) {
                        try { msg = JSON.parse(err.body).message || err.body; } catch(e) { msg = err.body; }
                    }
                    alert(msg);
                    startBtn.disabled = false;
                    startBtn.innerHTML = '<i class="bi bi-play-circle"></i> Start Service';
                });
            });
        }

        if (finishBtn) {
            finishBtn.addEventListener('click', function(e) {
                e.preventDefault();
                const url = `/transactions/${t.id}/finish`;
                finishBtn.disabled = true;
                finishBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Finishing...';

                fetch(url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'X-HTTP-Method-Override': 'PATCH',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                .then(res => {
                    if (!res.ok) return res.text().then(txt => { throw { status: res.status, body: txt }; });
                    return res.json();
                })
                .then(json => {
                    if (json && json.transaction) {
                        t.washing_status = json.transaction.washing_status || 'Finished';
                        t.finished_by = json.transaction.finished_by || t.finished_by;
                        displayTransactionDetails({ transaction: t });
                    } else {
                        alert(json.message || 'Finished');
                        window.location.reload();
                    }
                })
                .catch(err => {
                    console.error('Finish error', err);
                    let msg = 'Failed to finish service.';
                    if (err && err.body) {
                        try { msg = JSON.parse(err.body).message || err.body; } catch(e) { msg = err.body; }
                    }
                    alert(msg);
                    finishBtn.disabled = false;
                    finishBtn.innerHTML = '<i class="bi bi-check-circle"></i> Finish Service';
                });
            });
        }
    }

    // Form submission enhancements
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
                submitBtn.disabled = true;
                
                // Re-enable after 3 seconds as fallback
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            }
        });
    });

    // Auto-refresh functionality (optional)
    let autoRefreshInterval;
    const enableAutoRefresh = false; // Set to true if you want auto-refresh
    
    if (enableAutoRefresh) {
        autoRefreshInterval = setInterval(() => {
            // Only refresh if no modal is open
            if (modal.style.display === 'none') {
                window.location.reload();
            }
        }, 30000); // Refresh every 30 seconds
    }

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
    });

    // Make table rows clickable (navigate to transaction details) but ignore clicks on buttons/links
    function initClickableRows() {
        const rows = document.querySelectorAll('#transactionsTable tbody tr[data-href]');
        rows.forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', function(e) {
                // If an interactive element inside the row was clicked, don't open modal
                const interactiveTags = ['A', 'BUTTON', 'INPUT', 'SELECT', 'TEXTAREA', 'LABEL'];
                if (interactiveTags.includes(e.target.tagName)) return;

                // Also check if any parent of the target is an interactive element
                let el = e.target;
                while (el && el !== row) {
                    if (interactiveTags.includes(el.tagName)) return;
                    el = el.parentElement;
                }

                // Open the modal via existing function using data-id
                const id = row.getAttribute('data-id');
                if (id && typeof loadTransactionDetails === 'function') {
                    loadTransactionDetails(id);
                }
            });
        });
    }

    // Initialize clickable rows after DOM ready and after modal content changes (in case of re-render)
    initClickableRows();
});
</script>
@endsection