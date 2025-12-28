<?php


namespace Google\Service\GameServices;

class CloudAuditOptions extends \Google\Model
{
  protected $authorizationLoggingOptionsType = AuthorizationLoggingOptions::class;
  protected $authorizationLoggingOptionsDataType = '';
  
  public $logName;

  
  public function setAuthorizationLoggingOptions(AuthorizationLoggingOptions $authorizationLoggingOptions)
  {
    $this->authorizationLoggingOptions = $authorizationLoggingOptions;
  }
  
  public function getAuthorizationLoggingOptions()
  {
    return $this->authorizationLoggingOptions;
  }
  
  public function setLogName($logName)
  {
    $this->logName = $logName;
  }
  
  public function getLogName()
  {
    return $this->logName;
  }
}


class_alias(CloudAuditOptions::class, 'Google_Service_GameServices_CloudAuditOptions');
