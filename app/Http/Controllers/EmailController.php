<?php

namespace App\Http\Controllers;

use App\Services\GoogleService;
use Google_Service_Gmail;

class EmailController extends Controller
{
    public function index()
    {
        $client = GoogleService::client();
        $gmail = new Google_Service_Gmail($client);

        // Latest 10 INBOX messages (IDs)
        $list = $gmail->users_messages->listUsersMessages('me', [
            'labelIds'   => ['INBOX'],
            'maxResults' => 10,
        ]);

        $messages = [];
        foreach ($list->getMessages() ?? [] as $m) {
            $full = $gmail->users_messages->get('me', $m->getId(), ['format' => 'metadata', 'metadataHeaders' => ['Subject','From','Date']]);
            $hdrs = collect($full->getPayload()->getHeaders() ?? [])->keyBy('name');

            $messages[] = [
                'id'      => $full->getId(),
                'snippet' => $full->getSnippet(),
                'subject' => optional($hdrs->get('Subject'))->getValue(),
                'from'    => optional($hdrs->get('From'))->getValue(),
                'date'    => optional($hdrs->get('Date'))->getValue(),
            ];
        }

        return view('emails.index', compact('messages'));
    }
}
