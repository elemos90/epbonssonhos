<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Event;
use App\Helpers\HolidayHelper;

class EventController extends Controller
{
    /**
     * Calendário académico
     */
    public function index()
    {
        $eventModel = new Event();
        
        $year = $_GET['year'] ?? date('Y');
        $month = $_GET['month'] ?? date('m');
        $viewMode = $_GET['view'] ?? 'month';
        $category = $_GET['category'] ?? 'all';
        
        // Buscar eventos cadastrados pelo admin
        $adminEvents = $eventModel->all('starts_at ASC');
        
        // Filtrar eventos publicados
        $adminEvents = array_filter($adminEvents, function($event) use ($year, $month, $viewMode) {
            if ($event['status'] !== 'published') {
                return false;
            }
            
            $eventYear = date('Y', strtotime($event['starts_at']));
            $eventMonth = date('m', strtotime($event['starts_at']));
            
            // Para vista mensal ou semanal, filtrar pelo mês
            if ($viewMode === 'month' || $viewMode === 'week') {
                return $eventYear == $year && $eventMonth == $month;
            }
            
            // Para vista lista, mostrar todos do ano
            return $eventYear == $year;
        });
        
        // Carregar feriados nacionais automaticamente
        $holidays = HolidayHelper::getMozambiqueHolidays($year);
        
        // Filtrar feriados pelo mês se necessário
        if ($viewMode === 'month' || $viewMode === 'week') {
            $holidays = array_filter($holidays, function($holiday) use ($month) {
                $holidayMonth = date('m', strtotime($holiday['starts_at']));
                return $holidayMonth == $month;
            });
        }
        
        // Mesclar eventos do admin com feriados
        $allEvents = array_merge(array_values($adminEvents), array_values($holidays));
        
        // Filtrar por categoria se especificado
        if ($category !== 'all') {
            $allEvents = array_filter($allEvents, function($event) use ($category) {
                return ($event['category'] ?? 'academic') === $category;
            });
        }
        
        // Ordenar por data
        usort($allEvents, function($a, $b) {
            return strtotime($a['starts_at']) - strtotime($b['starts_at']);
        });
        
        return $this->view('events.calendar', [
            'pageTitle' => 'Calendário Académico',
            'events' => $allEvents,
            'year' => $year,
            'month' => $month,
            'viewMode' => $viewMode,
            'category' => $category
        ]);
    }
    
    /**
     * Gerar arquivo iCal para evento
     */
    public function ical($id)
    {
        $eventModel = new Event();
        $event = $eventModel->find($id);
        
        if (!$event || $event['status'] !== 'published') {
            http_response_code(404);
            die('Evento não encontrado');
        }
        
        // Gerar conteúdo iCal
        $ical = $this->generateIcal($event);
        
        // Headers para download
        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename="evento-' . $id . '.ics"');
        
        echo $ical;
        exit;
    }
    
    /**
     * Gerar conteúdo iCal
     */
    protected function generateIcal($event)
    {
        $dtstart = date('Ymd\THis', strtotime($event['starts_at']));
        $dtend = date('Ymd\THis', strtotime($event['ends_at']));
        $dtstamp = date('Ymd\THis');
        $uid = $event['id'] . '@epbonssonhos.co.mz';
        
        $ical = "BEGIN:VCALENDAR\r\n";
        $ical .= "VERSION:2.0\r\n";
        $ical .= "PRODID:-//Escola Privada Bons Sonhos//NONSGML v1.0//PT\r\n";
        $ical .= "BEGIN:VEVENT\r\n";
        $ical .= "UID:{$uid}\r\n";
        $ical .= "DTSTAMP:{$dtstamp}\r\n";
        $ical .= "DTSTART:{$dtstart}\r\n";
        $ical .= "DTEND:{$dtend}\r\n";
        $ical .= "SUMMARY:" . $this->escapeIcal($event['title']) . "\r\n";
        
        if ($event['description']) {
            $ical .= "DESCRIPTION:" . $this->escapeIcal($event['description']) . "\r\n";
        }
        
        if ($event['location']) {
            $ical .= "LOCATION:" . $this->escapeIcal($event['location']) . "\r\n";
        }
        
        $ical .= "END:VEVENT\r\n";
        $ical .= "END:VCALENDAR\r\n";
        
        return $ical;
    }
    
    /**
     * Escapar texto para iCal
     */
    protected function escapeIcal($text)
    {
        $text = str_replace("\r\n", "\n", $text);
        $text = str_replace("\n", "\\n", $text);
        $text = str_replace(",", "\\,", $text);
        $text = str_replace(";", "\\;", $text);
        return $text;
    }
}
