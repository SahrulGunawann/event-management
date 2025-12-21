<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand extends \Google\Model
{
  
  public const COMMAND_STATE_COMMAND_STATE_UNSPECIFIED = 'COMMAND_STATE_UNSPECIFIED';
  
  public const COMMAND_STATE_PENDING = 'PENDING';
  
  public const COMMAND_STATE_EXPIRED = 'EXPIRED';
  
  public const COMMAND_STATE_EXECUTED_BY_CLIENT = 'EXECUTED_BY_CLIENT';
  protected $commandResultType = GoogleChromeManagementVersionsV1ChromeBrowserProfileCommandCommandResult::class;
  protected $commandResultDataType = '';
  
  public $commandState;
  
  public $commandType;
  
  public $issueTime;
  
  public $name;
  
  public $payload;
  
  public $validDuration;

  
  public function setCommandResult(GoogleChromeManagementVersionsV1ChromeBrowserProfileCommandCommandResult $commandResult)
  {
    $this->commandResult = $commandResult;
  }
  
  public function getCommandResult()
  {
    return $this->commandResult;
  }
  
  public function setCommandState($commandState)
  {
    $this->commandState = $commandState;
  }
  
  public function getCommandState()
  {
    return $this->commandState;
  }
  
  public function setCommandType($commandType)
  {
    $this->commandType = $commandType;
  }
  
  public function getCommandType()
  {
    return $this->commandType;
  }
  
  public function setIssueTime($issueTime)
  {
    $this->issueTime = $issueTime;
  }
  
  public function getIssueTime()
  {
    return $this->issueTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setValidDuration($validDuration)
  {
    $this->validDuration = $validDuration;
  }
  
  public function getValidDuration()
  {
    return $this->validDuration;
  }
}


class_alias(GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand');
