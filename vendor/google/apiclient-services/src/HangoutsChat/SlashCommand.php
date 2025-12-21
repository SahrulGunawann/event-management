<?php


namespace Google\Service\HangoutsChat;

class SlashCommand extends \Google\Model
{
  
  public $commandId;

  
  public function setCommandId($commandId)
  {
    $this->commandId = $commandId;
  }
  
  public function getCommandId()
  {
    return $this->commandId;
  }
}


class_alias(SlashCommand::class, 'Google_Service_HangoutsChat_SlashCommand');
