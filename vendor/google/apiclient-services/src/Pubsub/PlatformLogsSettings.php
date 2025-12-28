<?php


namespace Google\Service\Pubsub;

class PlatformLogsSettings extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_DISABLED = 'DISABLED';
  
  public const SEVERITY_DEBUG = 'DEBUG';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public $severity;

  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(PlatformLogsSettings::class, 'Google_Service_Pubsub_PlatformLogsSettings');
