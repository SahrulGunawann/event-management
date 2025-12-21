<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ChromeBrowserProfileCommandCommandResult extends \Google\Model
{
  
  public const RESULT_TYPE_COMMAND_RESULT_TYPE_UNSPECIFIED = 'COMMAND_RESULT_TYPE_UNSPECIFIED';
  
  public const RESULT_TYPE_IGNORED = 'IGNORED';
  
  public const RESULT_TYPE_FAILURE = 'FAILURE';
  
  public const RESULT_TYPE_SUCCESS = 'SUCCESS';
  
  public $clientExecutionTime;
  
  public $resultCode;
  
  public $resultType;

  
  public function setClientExecutionTime($clientExecutionTime)
  {
    $this->clientExecutionTime = $clientExecutionTime;
  }
  
  public function getClientExecutionTime()
  {
    return $this->clientExecutionTime;
  }
  
  public function setResultCode($resultCode)
  {
    $this->resultCode = $resultCode;
  }
  
  public function getResultCode()
  {
    return $this->resultCode;
  }
  
  public function setResultType($resultType)
  {
    $this->resultType = $resultType;
  }
  
  public function getResultType()
  {
    return $this->resultType;
  }
}


class_alias(GoogleChromeManagementVersionsV1ChromeBrowserProfileCommandCommandResult::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ChromeBrowserProfileCommandCommandResult');
