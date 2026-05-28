<?php
class CronometroModel {
    public function formatearTiempo(int $ms): string {
        $horas    = floor($ms / 3600000);
        $minutos  = floor(($ms % 3600000) / 60000);
        $segundos = floor(($ms % 60000) / 1000);
        $centimas = floor(($ms % 1000) / 10);

        return sprintf('%02d:%02d:%02d.%02d', $horas, $minutos, $segundos, $centimas);
    }
}
