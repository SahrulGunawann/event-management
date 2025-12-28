<?php


namespace Google\Service\NetworkSecurity;

class ThreatOverride extends \Google\Model
{
  
  public const ACTION_THREAT_ACTION_UNSPECIFIED = 'THREAT_ACTION_UNSPECIFIED';
  
  public const ACTION_DEFAULT_ACTION = 'DEFAULT_ACTION';
  
  public const ACTION_ALLOW = 'ALLOW';
  
  public const ACTION_ALERT = 'ALERT';
  
  public const ACTION_DENY = 'DENY';
  
  public const TYPE_THREAT_TYPE_UNSPECIFIED = 'THREAT_TYPE_UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_VULNERABILITY = 'VULNERABILITY';
  
  public const TYPE_ANTIVIRUS = 'ANTIVIRUS';
  
  public const TYPE_SPYWARE = 'SPYWARE';
  
  public const TYPE_DNS = 'DNS';
  
  public $action;
  
  public $threatId;
  
  public $type;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setThreatId($threatId)
  {
    $this->threatId = $threatId;
  }
  
  public function getThreatId()
  {
    return $this->threatId;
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


class_alias(ThreatOverride::class, 'Google_Service_NetworkSecurity_ThreatOverride');
