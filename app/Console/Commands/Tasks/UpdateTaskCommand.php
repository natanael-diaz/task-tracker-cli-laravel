<?php

namespace App\Console\Commands\Tasks;

use App\Models\Task;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('task:update {id} {description?}')]
#[Description('Update Task')]
class UpdateTaskCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $validator = Validator::make($this->argument(), [
            'id' => 'required',
        ]);

        if ($validator->fails())
        {
            $this->fail('ID Task is Required');
        }

        $task = Task::find($this->argument('id'));

        $task->update([
            'description' => $this->argument('description') ?? $task->description
        ]);

        $this->info('Task Updated');
    }
}
