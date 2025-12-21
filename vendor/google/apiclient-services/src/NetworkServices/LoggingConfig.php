<?php


namespace Google\Service\NetworkServices;

class LoggingConfig extends \Google\Model
{
  
  public const LOG_SEVERITY_LOG_SEVERITY_UNSPECIFIED = 'LOG_SEVERITY_UNSPECIFIED';
  
  public const LOG_SEVERITY_NONE = 'NONE';
  
  public const LOG_SEVERITY_DEBUG = 'DEBUG';
  
  public const LOG_SEVERITY_INFO = 'INFO';
  
  public const LOG_SEVERITY_NOTICE = 'NOTICE';
  
  public const LOG_SEVERITY_WARNING = 'WARNING';
  
  public const LOG_SEVERITY_ERROR = 'ERROR';
  
  public const LOG_SEVERITY_CRITICAL = 'CRITICAL';
  
  public const LOG_SEVERITY_ALERT = 'ALERT';
  
  public const LOG_SEVERITY_EMERGENCY = 'EMERGENCY';
  
  public $logSeverity;

  
  public function setLogSeverity($logSeverity)
  {
    $this->logSeverity = $logSeverity;
  }
  
  public function getLogSeverity()
  {
    return $this->logSeverity;
  }
}


class_alias(LoggingConfig::class, 'Google_Service_NetworkServices_LoggingConfig');
