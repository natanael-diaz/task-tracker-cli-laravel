<?php

namespace App\Console\Commands\Tasks;

use App\Models\Task;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('task:mark {id} {status}')]
#[Description('Mark Task')]
class MarkTaskCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $task = Task::find($this->argument('id'));
        
        $validator = Validator::make($this->argument(), [
            'status' => function ($attribute, $value, $fail) use ($task) {
                if ($value === $task->status) {
                    $fail('Cannot Mark with Same Status');
                }
            }
        ]);

        if ($validator->fails())
        {
            $this->fail('Cannot Mark with Same Status');
        }

        $task->update([
            'status' => $this->argument('status'),
        ]);

        $this->info('Status Task Updated');
    }
}
