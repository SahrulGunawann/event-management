<?php


namespace Google\Service\CloudRun;

class ExecAction extends \Google\Collection
{
  protected $collection_key = 'command';
  
  public $command;

  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
}


class_alias(ExecAction::class, 'Google_Service_CloudRun_ExecAction');
