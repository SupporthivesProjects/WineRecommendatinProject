<style>
    .analytics-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        display: block;
        gap: 18px;
        transition: all .25s ease;
        box-shadow: 0 4px 20px rgba(0,0,0,.05);
        height: 100%;
    }

    .analytics-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(0,0,0,.12);
    }

    .analytics-icon {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: #fff;
    }

    .revenue-card .analytics-icon {
        background: linear-gradient(135deg,#10b981,#059669);
    }

    .orders-card .analytics-icon {
        background: linear-gradient(135deg,#3b82f6,#2563eb);
    }

    .bottles-card .analytics-icon {
        background: linear-gradient(135deg,#8b5cf6,#7c3aed);
    }

    .avg-card .analytics-icon {
        background: linear-gradient(135deg,#f59e0b,#d97706);
    }

    .analytics-label {
        display: block;
        color: #6b7280;
        font-size: 14px; 
        margin-bottom: 6px;
    }

   
    .analytics-value {
        margin: 0;
        font-size: clamp(18px, 2vw, 32px);
        font-weight: 700;
    }
</style>
