<?php

namespace App\Console\Commands\Tasks;

use App\Models\Task;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

#[Signature('task:add {description} {status=todo}')]
#[Description('Add Task')]
class AddTaskCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $validator = Validator::make($this->argument(), [
            'status' => [Rule::in(['todo', 'in-progress', 'done'])]
        ]);

        if ($validator->fails())
        {
            $this->fail('status must todo, in-progress or done');
        }

        Task::create([
            'description' => $this->argument('description'),
            'status'  => $this->argument('status')
        ]);
        $this->info('Task Edded');
    }
}
