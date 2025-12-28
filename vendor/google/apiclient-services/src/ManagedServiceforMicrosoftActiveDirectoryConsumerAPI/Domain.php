<?php


namespace Google\Service\ManagedServiceforMicrosoftActiveDirectoryConsumerAPI;

class Domain extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  
  public const STATE_PERFORMING_MAINTENANCE = 'PERFORMING_MAINTENANCE';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  protected $collection_key = 'trusts';
  
  public $admin;
  
  public $auditLogsEnabled;
  
  public $authorizedNetworks;
  
  public $createTime;
  
  public $fqdn;
  
  public $labels;
  
  public $locations;
  
  public $name;
  
  public $reservedIpRange;
  
  public $state;
  
  public $statusMessage;
  protected $trustsType = Trust::class;
  protected $trustsDataType = 'array';
  
  public $updateTime;

  
  public function setAdmin($admin)
  {
    $this->admin = $admin;
  }
  
  public function getAdmin()
  {
    return $this->admin;
  }
  
  public function setAuditLogsEnabled($auditLogsEnabled)
  {
    $this->auditLogsEnabled = $auditLogsEnabled;
  }
  
  public function getAuditLogsEnabled()
  {
    return $this->auditLogsEnabled;
  }
  
  public function setAuthorizedNetworks($authorizedNetworks)
  {
    $this->authorizedNetworks = $authorizedNetworks;
  }
  
  public function getAuthorizedNetworks()
  {
    return $this->authorizedNetworks;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFqdn($fqdn)
  {
    $this->fqdn = $fqdn;
  }
  
  public function getFqdn()
  {
    return $this->fqdn;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReservedIpRange($reservedIpRange)
  {
    $this->reservedIpRange = $reservedIpRange;
  }
  
  public function getReservedIpRange()
  {
    return $this->reservedIpRange;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  
  public function setTrusts($trusts)
  {
    $this->trusts = $trusts;
  }
  
  public function getTrusts()
  {
    return $this->trusts;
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


class_alias(Domain::class, 'Google_Service_ManagedServiceforMicrosoftActiveDirectoryConsumerAPI_Domain');
