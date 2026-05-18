<?php

namespace App\Console\Commands\Tasks;

use App\Models\Task;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('task:delete {id}')]
#[Description('Delete Task')]
class DeleteTaskCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $task = Task::find($this->argument('id'));

        $task->delete();

        $this->info('Task Deleted');
    }
}
