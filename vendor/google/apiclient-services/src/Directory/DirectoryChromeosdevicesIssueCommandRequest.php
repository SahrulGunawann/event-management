<?php


namespace Google\Service\Directory;

class DirectoryChromeosdevicesIssueCommandRequest extends \Google\Model
{
  
  public const COMMAND_TYPE_COMMAND_TYPE_UNSPECIFIED = 'COMMAND_TYPE_UNSPECIFIED';
  
  public const COMMAND_TYPE_REBOOT = 'REBOOT';
  
  public const COMMAND_TYPE_TAKE_A_SCREENSHOT = 'TAKE_A_SCREENSHOT';
  
  public const COMMAND_TYPE_SET_VOLUME = 'SET_VOLUME';
  
  public const COMMAND_TYPE_WIPE_USERS = 'WIPE_USERS';
  
  public const COMMAND_TYPE_REMOTE_POWERWASH = 'REMOTE_POWERWASH';
  
  public const COMMAND_TYPE_DEVICE_START_CRD_SESSION = 'DEVICE_START_CRD_SESSION';
  
  public const COMMAND_TYPE_CAPTURE_LOGS = 'CAPTURE_LOGS';
  
  public const COMMAND_TYPE_FETCH_CRD_AVAILABILITY_INFO = 'FETCH_CRD_AVAILABILITY_INFO';
  
  public const COMMAND_TYPE_FETCH_SUPPORT_PACKET = 'FETCH_SUPPORT_PACKET';
  
  public $commandType;
  
  public $payload;

  
  public function setCommandType($commandType)
  {
    $this->commandType = $commandType;
  }
  
  public function getCommandType()
  {
    return $this->commandType;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(DirectoryChromeosdevicesIssueCommandRequest::class, 'Google_Service_Directory_DirectoryChromeosdevicesIssueCommandRequest');
