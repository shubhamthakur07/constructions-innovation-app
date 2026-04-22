<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class ScheduleRun extends BaseCommand
{
    protected $group = 'Schedule';
    protected $name = 'schedule:run';
    protected $description = 'Runs tasks dependent on the current schedule.';

    public function run(array $params)
    {
        $timestamp = time();
        $currentTime = date('H:i', $timestamp);

        CLI::write("Scheduler checking tasks for time: {$currentTime}", 'green');

        if ($currentTime === '00:00') {
            CLI::write('Time match [00:00]: Running content:generate...', 'yellow');

            $command = new \App\Commands\GenerateContent($this->logger, $this->commands);
            $command->run([]);

            CLI::write('Task content:generate completed.', 'green');
        } else {
            CLI::write('No tasks scheduled for this minute.', 'white');
        }
    }
}
