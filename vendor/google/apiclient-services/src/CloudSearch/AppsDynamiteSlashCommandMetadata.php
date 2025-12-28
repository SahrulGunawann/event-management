<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSlashCommandMetadata extends \Google\Model
{
  
  public $argumentsHint;
  
  public $commandId;
  
  public $commandName;
  protected $idType = AppsDynamiteUserId::class;
  protected $idDataType = '';
  
  public $triggersDialog;
  
  public $type;

  
  public function setArgumentsHint($argumentsHint)
  {
    $this->argumentsHint = $argumentsHint;
  }
  
  public function getArgumentsHint()
  {
    return $this->argumentsHint;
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
  
  public function setId(AppsDynamiteUserId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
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


class_alias(AppsDynamiteSlashCommandMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteSlashCommandMetadata');
