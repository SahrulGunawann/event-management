<?php


namespace Google\Service\HangoutsChat;

class SlashCommandMetadata extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_ADD = 'ADD';
  
  public const TYPE_INVOKE = 'INVOKE';
  protected $botType = User::class;
  protected $botDataType = '';
  
  public $commandId;
  
  public $commandName;
  
  public $triggersDialog;
  
  public $type;

  
  public function setBot(User $bot)
  {
    $this->bot = $bot;
  }
  
  public function getBot()
  {
    return $this->bot;
  }
  
  public function setCommandId($commandId)
  {
    $this->commandId = $commandId;
  }
  
  public function getCommandId()
  {
    return $this->commandId;
  }
  
  public function setCommandName($commandName)
  {
    $this->commandName = $commandName;
  }
  
  public function getCommandName()
  {
    return $this->commandName;
  }
  
  public function setTriggersDialog($triggersDialog)
  {
    $this->triggersDialog = $triggersDialog;
  }
  
  public function getTriggersDialog()
  {
    return $this->triggersDialog;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SlashCommandMetadata::class, 'Google_Service_HangoutsChat_SlashCommandMetadata');
