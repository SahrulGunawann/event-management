<?php


namespace Google\Service\Directory;

class DirectoryChromeosdevicesCommand extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_EXPIRED = 'EXPIRED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_SENT_TO_CLIENT = 'SENT_TO_CLIENT';
  
  public const STATE_ACKED_BY_CLIENT = 'ACKED_BY_CLIENT';
  
  public const STATE_EXECUTED_BY_CLIENT = 'EXECUTED_BY_CLIENT';
  
  public const TYPE_COMMAND_TYPE_UNSPECIFIED = 'COMMAND_TYPE_UNSPECIFIED';
  
  public const TYPE_REBOOT = 'REBOOT';
  
  public const TYPE_TAKE_A_SCREENSHOT = 'TAKE_A_SCREENSHOT';
  
  public const TYPE_SET_VOLUME = 'SET_VOLUME';
  
  public const TYPE_WIPE_USERS = 'WIPE_USERS';
  
  public const TYPE_REMOTE_POWERWASH = 'REMOTE_POWERWASH';
  
  public const TYPE_DEVICE_START_CRD_SESSION = 'DEVICE_START_CRD_SESSION';
  
  public const TYPE_CAPTURE_LOGS = 'CAPTURE_LOGS';
  
  public const TYPE_FETCH_CRD_AVAILABILITY_INFO = 'FETCH_CRD_AVAILABILITY_INFO';
  
  public const TYPE_FETCH_SUPPORT_PACKET = 'FETCH_SUPPORT_PACKET';
  
  public $commandExpireTime;
  
  public $commandId;
  protected $commandResultType = DirectoryChromeosdevicesCommandResult::class;
  protected $commandResultDataType = '';
  
  public $issueTime;
  
  public $payload;
  
  public $state;
  
  public $type;

  
  public function setCommandExpireTime($commandExpireTime)
  {
    $this->commandExpireTime = $commandExpireTime;
  }
  
  public function getCommandExpireTime()
  {
    return $this->commandExpireTime;
  }
  
  public function setCommandId($commandId)
  {
    $this->commandId = $commandId;
  }
  
  public function getCommandId()
  {
    return $this->commandId;
  }
  
  public function setCommandResult(DirectoryChromeosdevicesCommandResult $commandResult)
  {
    $this->commandResult = $commandResult;
  }
  
  public function getCommandResult()
  {
    return $this->commandResult;
  }
  
  public function setIssueTime($issueTime)
  {
    $this->issueTime = $issueTime;
  }
  
  public function getIssueTime()
  {
    return $this->issueTime;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(DirectoryChromeosdevicesCommand::class, 'Google_Service_Directory_DirectoryChromeosdevicesCommand');
