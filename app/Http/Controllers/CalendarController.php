<?php
namespace App\Http\Controllers;

use App\Services\GoogleService;
use Google_Service_Calendar;

class CalendarController extends Controller
{
    public function index()
    {
        $client = GoogleService::client();
        $service = new Google_Service_Calendar($client);

        $now = date('c');
        $events = $service->events->listEvents('primary', [
            'timeMin' => $now,
            'maxResults' => 10,
            'singleEvents' => true,
            'orderBy' => 'startTime',
        ])->getItems();

        return view('calendar.index', compact('events'));
    }
}