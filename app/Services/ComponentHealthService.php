<?php

namespace App\Services;

class ComponentHealthService
{
    /**
     * Calculate health status of a component based on bike's total km
     * 
     * @param array|object $component
     * @param int $bikeTotalKm
     * @return array
     */
    public function calculateHealth($component, int $bikeTotalKm): array
    {
        // Handle array or object
        $installKm = is_array($component) ? $component['install_km'] : $component->install_km;
        $intervalKm = is_array($component) ? $component['replacement_interval_km'] : $component->replacement_interval_km;

        $pemakaianKm = $bikeTotalKm - $installKm;
        
        // Ensure pemakaianKm is not negative (in case install_km is higher than total_km incorrectly)
        if ($pemakaianKm < 0) {
            $pemakaianKm = 0;
        }

        $sisaKm = $intervalKm - $pemakaianKm;

        $persentase = ($intervalKm > 0) ? ($sisaKm / $intervalKm) * 100 : 0;
        
        // Status logic
        $status = 'Merah';
        if ($persentase > 20) {
            $status = 'Hijau';
        } elseif ($persentase > 0 && $persentase <= 20) {
            $status = 'Kuning';
        }

        return [
            'pemakaian_km' => $pemakaianKm,
            'sisa_km'      => $sisaKm,
            'persentase'   => round($persentase, 2),
            'status'       => $status
        ];
    }
}
