<?php


namespace Google\Service\HangoutsChat;

class AppCommandMetadata extends \Google\Model
{
  
  public const APP_COMMAND_TYPE_APP_COMMAND_TYPE_UNSPECIFIED = 'APP_COMMAND_TYPE_UNSPECIFIED';
  
  public const APP_COMMAND_TYPE_SLASH_COMMAND = 'SLASH_COMMAND';
  
  public const APP_COMMAND_TYPE_QUICK_COMMAND = 'QUICK_COMMAND';
  
  public $appCommandId;
  
  public $appCommandType;

  
  public function setAppCommandId($appCommandId)
  {
    $this->appCommandId = $appCommandId;
  }
  
  public function getAppCommandId()
  {
    return $this->appCommandId;
  }
  
  public function setAppCommandType($appCommandType)
  {
    $this->appCommandType = $appCommandType;
  }
  
  public function getAppCommandType()
  {
    return $this->appCommandType;
  }
}


class_alias(AppCommandMetadata::class, 'Google_Service_HangoutsChat_AppCommandMetadata');
