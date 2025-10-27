<style>
    .page-header {
        background: linear-gradient(135deg, #0ea5e9, #2563eb, #7c3aed);
    }

    .page-header .title {
        color: #fff
    }

    .payment-card {
        border: 0;
        box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .06)
    }
</style>
<div class="payrolls-content">
    <section class="page-header py-4 py-md-5 mb-3 mb-md-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2">
                <div>
                    <h1 class="h3 h-md-2 fw-bold title mb-1"><i class="fa fa-receipt me-2"></i>Payments</h1>
                    <p class="mb-0 text-white-50">Review successful payroll transactions.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-4">
        <?php include_once("fetch-data/get-payrolls.php"); ?>
    </div>
</div>