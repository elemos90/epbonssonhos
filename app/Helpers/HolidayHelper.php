<?php

namespace App\Helpers;

/**
 * Helper para Feriados Nacionais de Moçambique
 */
class HolidayHelper
{
    /**
     * Obter todos os feriados de Moçambique para um ano
     */
    public static function getMozambiqueHolidays($year)
    {
        $holidays = [];
        
        // Feriados Fixos
        $fixedHolidays = [
            '01-01' => 'Ano Novo',
            '02-03' => 'Dia dos Heróis Moçambicanos',
            '04-07' => 'Dia da Mulher Moçambicana',
            '05-01' => 'Dia Internacional dos Trabalhadores',
            '06-25' => 'Dia da Independência',
            '09-07' => 'Dia da Vitória',
            '09-25' => 'Dia das Forças Armadas de Libertação Nacional',
            '10-04' => 'Dia da Paz e Reconciliação',
            '12-25' => 'Dia da Família (Natal)',
        ];
        
        foreach ($fixedHolidays as $date => $name) {
            $holidays[] = [
                'title' => $name,
                'starts_at' => $year . '-' . $date . ' 00:00:00',
                'ends_at' => $year . '-' . $date . ' 23:59:59',
                'category' => 'holiday',
                'is_holiday' => true,
                'all_day' => true,
                'description' => 'Feriado Nacional de Moçambique',
                'location' => 'Moçambique',
                'status' => 'published'
            ];
        }
        
        // Feriados Móveis (baseados na Páscoa)
        $easter = self::getEasterDate($year);
        
        // Sexta-feira Santa (2 dias antes da Páscoa)
        $goodFriday = date('Y-m-d', strtotime($easter . ' -2 days'));
        $holidays[] = [
            'title' => 'Sexta-feira Santa',
            'starts_at' => $goodFriday . ' 00:00:00',
            'ends_at' => $goodFriday . ' 23:59:59',
            'category' => 'holiday',
            'is_holiday' => true,
            'all_day' => true,
            'description' => 'Feriado Nacional de Moçambique',
            'location' => 'Moçambique',
            'status' => 'published'
        ];
        
        // Ordenar por data
        usort($holidays, function($a, $b) {
            return strtotime($a['starts_at']) - strtotime($b['starts_at']);
        });
        
        return $holidays;
    }
    
    /**
     * Calcular data da Páscoa para um ano
     */
    private static function getEasterDate($year)
    {
        // Algoritmo de Meeus para calcular a Páscoa
        $a = $year % 19;
        $b = floor($year / 100);
        $c = $year % 100;
        $d = floor($b / 4);
        $e = $b % 4;
        $f = floor(($b + 8) / 25);
        $g = floor(($b - $f + 1) / 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = floor($c / 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = floor(($a + 11 * $h + 22 * $l) / 451);
        $month = floor(($h + $l - 7 * $m + 114) / 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;
        
        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }
    
    /**
     * Verificar se uma data é feriado
     */
    public static function isHoliday($date, $year = null)
    {
        if (!$year) {
            $year = date('Y', strtotime($date));
        }
        
        $holidays = self::getMozambiqueHolidays($year);
        $checkDate = date('Y-m-d', strtotime($date));
        
        foreach ($holidays as $holiday) {
            $holidayDate = date('Y-m-d', strtotime($holiday['starts_at']));
            if ($holidayDate === $checkDate) {
                return $holiday['title'];
            }
        }
        
        return false;
    }
    
    /**
     * Obter próximo feriado
     */
    public static function getNextHoliday()
    {
        $year = date('Y');
        $today = date('Y-m-d');
        $holidays = self::getMozambiqueHolidays($year);
        
        foreach ($holidays as $holiday) {
            $holidayDate = date('Y-m-d', strtotime($holiday['starts_at']));
            if ($holidayDate >= $today) {
                return $holiday;
            }
        }
        
        // Se não houver mais feriados este ano, retornar o primeiro do próximo ano
        $nextYearHolidays = self::getMozambiqueHolidays($year + 1);
        return $nextYearHolidays[0] ?? null;
    }
    
    /**
     * Contar dias úteis entre duas datas (excluindo feriados e fins de semana)
     */
    public static function countWorkingDays($startDate, $endDate)
    {
        $start = strtotime($startDate);
        $end = strtotime($endDate);
        $workingDays = 0;
        
        $year = date('Y', $start);
        $holidays = self::getMozambiqueHolidays($year);
        $holidayDates = array_map(function($h) {
            return date('Y-m-d', strtotime($h['starts_at']));
        }, $holidays);
        
        while ($start <= $end) {
            $dayOfWeek = date('N', $start);
            $currentDate = date('Y-m-d', $start);
            
            // Contar se não for fim de semana (6=sábado, 7=domingo) nem feriado
            if ($dayOfWeek < 6 && !in_array($currentDate, $holidayDates)) {
                $workingDays++;
            }
            
            $start = strtotime('+1 day', $start);
        }
        
        return $workingDays;
    }
}
