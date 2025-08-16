<?php

namespace App\Http\Controllers;

use App\Services\GoogleService;
use Google_Service_Tasks;

class TasksController extends Controller
{
    public function index()
    {
        $client = GoogleService::client();
        $tasksService = new Google_Service_Tasks($client);

        // Get the user's default task list (usually "Tasks")
        $taskLists = $tasksService->tasklists->listTasklists(['maxResults' => 10])->getItems();
        $defaultListId = $taskLists ? $taskLists[0]->getId() : null;

        $tasks = [];
        if ($defaultListId) {
            $items = $tasksService->tasks->listTasks($defaultListId, [
                'maxResults' => 20,
                'showCompleted' => true,
                'showHidden' => false,
                'showDeleted' => false,
            ])->getItems();

            foreach ($items ?? [] as $t) {
                $tasks[] = [
                    'title'       => $t->getTitle(),
                    'status'      => $t->getStatus(), // "needsAction" | "completed"
                    'due'         => $t->getDue(),
                    'updated'     => $t->getUpdated(),
                    'notes'       => $t->getNotes(),
                ];
            }
        }

        return view('tasks.index', compact('tasks'));
    }
}
