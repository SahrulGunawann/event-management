<?php


namespace Google\Service\NetworkSecurity;

class SeverityOverride extends \Google\Model
{
  
  public const ACTION_THREAT_ACTION_UNSPECIFIED = 'THREAT_ACTION_UNSPECIFIED';
  
  public const ACTION_DEFAULT_ACTION = 'DEFAULT_ACTION';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_ALERT = 'ALERT';
  
  public const ACTION_DENY = 'DENY';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_INFORMATIONAL = 'INFORMATIONAL';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public $action;
  
  public $severity;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(SeverityOverride::class, 'Google_Service_NetworkSecurity_SeverityOverride');
