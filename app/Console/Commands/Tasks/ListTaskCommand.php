<?php

namespace App\Console\Commands\Tasks;

use App\Models\Task;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('task:list {status?}')]
#[Description('List Task')]
class ListTaskCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $task = Task::query();

        if($this->argument('status') !== null)
        {
            $task->where('status', $this->argument('status'));
        }

        $task = $task->get();
        $this->info('List Task');
        $this->info(json_encode($task));
    }
}
