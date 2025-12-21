<?php


namespace Google\Service\Directory;

class DirectoryChromeosdevicesCommandResult extends \Google\Model
{
  
  public const RESULT_COMMAND_RESULT_TYPE_UNSPECIFIED = 'COMMAND_RESULT_TYPE_UNSPECIFIED';
  
  public const RESULT_IGNORED = 'IGNORED';
  
  public const RESULT_FAILURE = 'FAILURE';
  
  public const RESULT_SUCCESS = 'SUCCESS';
  
  public $commandResultPayload;
  
  public $errorMessage;
  
  public $executeTime;
  
  public $result;

  
  public function setCommandResultPayload($commandResultPayload)
  {
    $this->commandResultPayload = $commandResultPayload;
  }
  
  public function getCommandResultPayload()
  {
    return $this->commandResultPayload;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setExecuteTime($executeTime)
  {
    $this->executeTime = $executeTime;
  }
  
  public function getExecuteTime()
  {
    return $this->executeTime;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(DirectoryChromeosdevicesCommandResult::class, 'Google_Service_Directory_DirectoryChromeosdevicesCommandResult');
