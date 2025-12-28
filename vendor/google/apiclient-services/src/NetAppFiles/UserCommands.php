<?php


namespace Google\Service\NetAppFiles;

class UserCommands extends \Google\Collection
{
  protected $collection_key = 'commands';
  
  public $commands;

  
  public function setCommands($commands)
  {
    $this->commands = $commands;
  }
  
  public function getCommands()
  {
    return $this->commands;
  }
}


class_alias(UserCommands::class, 'Google_Service_NetAppFiles_UserCommands');
