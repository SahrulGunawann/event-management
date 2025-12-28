<?php


namespace Google\Service\Logging;

class LogLine extends \Google\Model
{
  
  public const SEVERITY_DEFAULT = 'DEFAULT';
  
  public const SEVERITY_DEBUG = 'DEBUG';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const SEVERITY_NOTICE = 'NOTICE';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const SEVERITY_ALERT = 'ALERT';
  
  public const SEVERITY_EMERGENCY = 'EMERGENCY';
  
  public $logMessage;
  
  public $severity;
  protected $sourceLocationType = SourceLocation::class;
  protected $sourceLocationDataType = '';
  
  public $time;

  
  public function setLogMessage($logMessage)
  {
    $this->logMessage = $logMessage;
  }
  
  public function getLogMessage()
  {
    return $this->logMessage;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setSourceLocation(SourceLocation $sourceLocation)
  {
    $this->sourceLocation = $sourceLocation;
  }
  
  public function getSourceLocation()
  {
    return $this->sourceLocation;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(LogLine::class, 'Google_Service_Logging_LogLine');
