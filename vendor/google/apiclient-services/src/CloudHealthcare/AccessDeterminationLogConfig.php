<?php


namespace Google\Service\CloudHealthcare;

class AccessDeterminationLogConfig extends \Google\Model
{
  
  public const LOG_LEVEL_LOG_LEVEL_UNSPECIFIED = 'LOG_LEVEL_UNSPECIFIED';
  
  public const LOG_LEVEL_DISABLED = 'DISABLED';
  
  public const LOG_LEVEL_MINIMUM = 'MINIMUM';
  
  public const LOG_LEVEL_VERBOSE = 'VERBOSE';
  
  public $logLevel;

  
  public function setLogLevel($logLevel)
  {
    $this->logLevel = $logLevel;
  }
  
  public function getLogLevel()
  {
    return $this->logLevel;
  }
}


class_alias(AccessDeterminationLogConfig::class, 'Google_Service_CloudHealthcare_AccessDeterminationLogConfig');
