<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class Trust extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_CONNECTED = 'CONNECTED';
  
  public const STATE_DISCONNECTED = 'DISCONNECTED';
  
  public const TRUST_DIRECTION_TRUST_DIRECTION_UNSPECIFIED = 'TRUST_DIRECTION_UNSPECIFIED';
  
  public const TRUST_DIRECTION_INBOUND = 'INBOUND';
  
  public const TRUST_DIRECTION_OUTBOUND = 'OUTBOUND';
  
  public const TRUST_DIRECTION_BIDIRECTIONAL = 'BIDIRECTIONAL';
  
  public const TRUST_TYPE_TRUST_TYPE_UNSPECIFIED = 'TRUST_TYPE_UNSPECIFIED';
  
  public const TRUST_TYPE_FOREST = 'FOREST';
  
  public const TRUST_TYPE_EXTERNAL = 'EXTERNAL';
  protected $collection_key = 'targetDnsIpAddresses';
  
  public $createTime;
  
  public $lastTrustHeartbeatTime;
  
  public $selectiveAuthentication;
  
  public $state;
  
  public $stateDescription;
  
  public $targetDnsIpAddresses;
  
  public $targetDomainName;
  
  public $trustDirection;
  
  public $trustHandshakeSecret;
  
  public $trustType;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLastTrustHeartbeatTime($lastTrustHeartbeatTime)
  {
    $this->lastTrustHeartbeatTime = $lastTrustHeartbeatTime;
  }
  
  public function getLastTrustHeartbeatTime()
  {
    return $this->lastTrustHeartbeatTime;
  }
  
  public function setSelectiveAuthentication($selectiveAuthentication)
  {
    $this->selectiveAuthentication = $selectiveAuthentication;
  }
  
  public function getSelectiveAuthentication()
  {
    return $this->selectiveAuthentication;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDescription($stateDescription)
  {
    $this->stateDescription = $stateDescription;
  }
  
  public function getStateDescription()
  {
    return $this->stateDescription;
  }
  
  public function setTargetDnsIpAddresses($targetDnsIpAddresses)
  {
    $this->targetDnsIpAddresses = $targetDnsIpAddresses;
  }
  
  public function getTargetDnsIpAddresses()
  {
    return $this->targetDnsIpAddresses;
  }
  
  public function setTargetDomainName($targetDomainName)
  {
    $this->targetDomainName = $targetDomainName;
  }
  
  public function getTargetDomainName()
  {
    return $this->targetDomainName;
  }
  
  public function setTrustDirection($trustDirection)
  {
    $this->trustDirection = $trustDirection;
  }
  
  public function getTrustDirection()
  {
    return $this->trustDirection;
  }
  
  public function setTrustHandshakeSecret($trustHandshakeSecret)
  {
    $this->trustHandshakeSecret = $trustHandshakeSecret;
  }
  
  public function getTrustHandshakeSecret()
  {
    return $this->trustHandshakeSecret;
  }
  
  public function setTrustType($trustType)
  {
    $this->trustType = $trustType;
  }
  
  public function getTrustType()
  {
    return $this->trustType;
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


class_alias(Trust::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_Trust');
