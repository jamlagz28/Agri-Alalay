<?php
function generateBookingNumber() {
    return 'AGRI-' . date('Ymd') . '-' . rand(1000, 9999);
}

function formatCurrency($amount) {
    return '₱' . number_format($amount, 2);
}

function getStatusBadge($status) {
    $colors = [
        'pending' => 'orange',
        'confirmed' => 'blue',
        'completed' => 'green',
        'cancelled' => 'red'
    ];
    $color = $colors[$status] ?? 'gray';
    return "<span style='background: $color; color: white; padding: 3px 8px; border-radius: 5px;'>$status</span>";
}
?>