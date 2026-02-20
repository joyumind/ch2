<?php
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'التقويم التفاعلي';

include 'layout/header.php';
include 'layout/sidebar.php';
?>

<!-- FullCalendar Dependencies -->
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

<main class="main-content">
    <header class="top-bar">
        <div class="page-title">
            <h1>الأجندة والتقويم التفاعلي</h1>
        </div>
        <div class="user-profile">
            <span>مرحباً، <strong><?php echo htmlspecialchars($_SESSION['full_name']); ?></strong></span>
        </div>
    </header>

    <div class="content-wrapper">
        <div style="background: white; padding: 1.5rem; border-radius: 12px; box-shadow: var(--shadow); border: 1px solid var(--border-color);">
            
            <!-- مفتاح الخريطة (Legend) -->
            <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid #f1f5f9;">
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem;">
                    <span style="width: 12px; height: 12px; border-radius: 2px; background: #10b981;"></span> جلسات المحاكم
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem;">
                    <span style="width: 12px; height: 12px; border-radius: 2px; background: #ef4444;"></span> مهام عاجلة
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem;">
                    <span style="width: 12px; height: 12px; border-radius: 2px; background: #f59e0b;"></span> مهام متوسطة
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem;">
                    <span style="width: 12px; height: 12px; border-radius: 2px; background: #3b82f6;"></span> مهام عادية
                </div>
            </div>

            <!-- حاوية التقويم -->
            <div id='calendar' style="min-height: 700px;"></div>
        </div>
    </div>

    <!-- النافذة المنبثقة السريعة (Quick View Modal) -->
    <div id="eventModal" class="modal-overlay">
        <div class="modal-card">
            <div class="modal-header">
                <h3 id="modalTitle">تفاصيل الحدث</h3>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="info-row">
                    <span class="label">النوع:</span>
                    <span id="modalType" class="badge"></span>
                </div>
                <div class="info-row">
                    <span class="label">رقم القضية:</span>
                    <span id="modalCase"></span>
                </div>
                <div class="info-row" id="locationRow">
                    <span class="label">المكان:</span>
                    <span id="modalLocation"></span>
                </div>
                <div class="info-row">
                    <span class="label">الوقت:</span>
                    <span id="modalTime"></span>
                </div>
                <div class="info-row">
                    <span class="label">التفاصيل:</span>
                    <div id="modalDesc" style="margin-top: 5px; color: #475569; font-size: 0.9rem;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <a id="modalEditBtn" href="#" class="btn btn-primary" style="width: 100%; text-align: center; text-decoration: none; display: block;">
                    <i class="fas fa-edit"></i> تعديل كامل
                </a>
            </div>
        </div>
    </div>
</main>

<style>
    /* تخصيص مظهر التقويم ليناسب التصميم العام */
    .fc {
        direction: rtl;
        font-family: 'Cairo', sans-serif;
    }
    .fc-toolbar-title {
        font-size: 1.25rem !important;
        font-weight: 700;
        color: var(--primary-color);
    }
    .fc-button-primary {
        background-color: var(--secondary-color) !important;
        border-color: var(--secondary-color) !important;
    }
    .fc-button-primary:hover {
        background-color: var(--primary-color) !important;
    }
    .fc-event {
        cursor: pointer;
        padding: 2px 4px;
        transition: transform 0.1s;
    }
    .fc-event:hover {
        transform: scale(1.02);
        z-index: 10;
    }

    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        backdrop-filter: blur(4px);
    }
    .modal-card {
        background: white;
        width: 90%;
        max-width: 450px;
        border-radius: 12px;
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        overflow: hidden;
        animation: modalSlideUp 0.3s ease-out;
    }
    @keyframes modalSlideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .modal-header {
        padding: 1.25rem;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .modal-header h3 { margin: 0; font-size: 1.1rem; font-weight: 700; }
    .close-modal { background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #64748b; }
    .modal-body { padding: 1.5rem; }
    .info-row { margin-bottom: 1rem; }
    .info-row .label { font-weight: 700; color: #64748b; margin-left: 10px; font-size: 0.9rem; }
    .badge { padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 700; background: #e2e8f0; }
    .modal-footer { padding: 1.25rem; border-top: 1px solid #e2e8f0; }

</style>

<script>
    function closeModal() {
        document.getElementById('eventModal').style.display = 'none';
    }

    // إغلاق المودال عند النقر خارجه
    window.onclick = function(event) {
        let modal = document.getElementById('eventModal');
        if (event.target == modal) {
            closeModal();
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'ar',
            direction: 'rtl',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listMonth'
            },
            buttonText: {
                today: 'اليوم',
                month: 'شهر',
                week: 'أسبوع',
                list: 'أجندة'
            },
            events: 'api/calendar_events.php',
            eventClick: function(info) {
                info.jsEvent.preventDefault(); // منع الانتقال المباشر

                const props = info.event.extendedProps;
                
                document.getElementById('modalTitle').innerText = info.event.title;
                document.getElementById('modalType').innerText = props.type;
                document.getElementById('modalCase').innerText = props.case_number;
                document.getElementById('modalTime').innerText = props.time;
                document.getElementById('modalDesc').innerText = props.description;
                document.getElementById('modalEditBtn').href = info.event.url;

                // التعامل مع المكان (للجلسات فقط)
                const locRow = document.getElementById('locationRow');
                if (props.location) {
                    locRow.style.display = 'block';
                    document.getElementById('modalLocation').innerText = props.location;
                } else {
                    locRow.style.display = 'none';
                }

                // عرض المودال
                document.getElementById('eventModal').style.display = 'flex';
            }
        });
        calendar.render();
    });
</script>

<?php include 'layout/footer.php'; ?>
