<?php


namespace Google\Service\IDS;

class Endpoint extends \Google\Collection
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_INFORMATIONAL = 'INFORMATIONAL';
  
  public const SEVERITY_LOW = 'LOW';
  
  public const SEVERITY_MEDIUM = 'MEDIUM';
  
  public const SEVERITY_HIGH = 'HIGH';
  
  public const SEVERITY_CRITICAL = 'CRITICAL';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_UPDATING = 'UPDATING';
  protected $collection_key = 'threatExceptions';
  
  public $createTime;
  
  public $description;
  
  public $endpointForwardingRule;
  
  public $endpointIp;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $severity;
  
  public $state;
  
  public $threatExceptions;
  
  public $trafficLogs;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEndpointForwardingRule($endpointForwardingRule)
  {
    $this->endpointForwardingRule = $endpointForwardingRule;
  }
  
  public function getEndpointForwardingRule()
  {
    return $this->endpointForwardingRule;
  }
  
  public function setEndpointIp($endpointIp)
  {
    $this->endpointIp = $endpointIp;
  }
  
  public function getEndpointIp()
  {
    return $this->endpointIp;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setThreatExceptions($threatExceptions)
  {
    $this->threatExceptions = $threatExceptions;
  }
  
  public function getThreatExceptions()
  {
    return $this->threatExceptions;
  }
  
  public function setTrafficLogs($trafficLogs)
  {
    $this->trafficLogs = $trafficLogs;
  }
  
  public function getTrafficLogs()
  {
    return $this->trafficLogs;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Endpoint::class, 'Google_Service_IDS_Endpoint');
