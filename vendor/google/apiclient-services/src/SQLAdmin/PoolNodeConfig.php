<?php


namespace Google\Service\SQLAdmin;

class PoolNodeConfig extends \Google\Collection
{
  
  public const STATE_SQL_INSTANCE_STATE_UNSPECIFIED = 'SQL_INSTANCE_STATE_UNSPECIFIED';
  
  public const STATE_RUNNABLE = 'RUNNABLE';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_PENDING_DELETE = 'PENDING_DELETE';
  
  public const STATE_PENDING_CREATE = 'PENDING_CREATE';
  
  public const STATE_MAINTENANCE = 'MAINTENANCE';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_ONLINE_MAINTENANCE = 'ONLINE_MAINTENANCE';
  
  public const STATE_REPAIRING = 'REPAIRING';
  protected $collection_key = 'pscAutoConnections';
  
  public $dnsName;
  protected $dnsNamesType = DnsNameMapping::class;
  protected $dnsNamesDataType = 'array';
  
  public $gceZone;
  protected $ipAddressesType = IpMapping::class;
  protected $ipAddressesDataType = 'array';
  
  public $name;
  protected $pscAutoConnectionsType = PscAutoConnectionConfig::class;
  protected $pscAutoConnectionsDataType = 'array';
  
  public $pscServiceAttachmentLink;
  
  public $state;

  
  public function setDnsName($dnsName)
  {
    $this->dnsName = $dnsName;
  }
  
  public function getDnsName()
  {
    return $this->dnsName;
  }
  
  public function setDnsNames($dnsNames)
  {
    $this->dnsNames = $dnsNames;
  }
  
  public function getDnsNames()
  {
    return $this->dnsNames;
  }
  
  public function setGceZone($gceZone)
  {
    $this->gceZone = $gceZone;
  }
  
  public function getGceZone()
  {
    return $this->gceZone;
  }
  
  public function setIpAddresses($ipAddresses)
  {
    $this->ipAddresses = $ipAddresses;
  }
  
  public function getIpAddresses()
  {
    return $this->ipAddresses;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPscAutoConnections($pscAutoConnections)
  {
    $this->pscAutoConnections = $pscAutoConnections;
  }
  
  public function getPscAutoConnections()
  {
    return $this->pscAutoConnections;
  }
  
  public function setPscServiceAttachmentLink($pscServiceAttachmentLink)
  {
    $this->pscServiceAttachmentLink = $pscServiceAttachmentLink;
  }
  
  public function getPscServiceAttachmentLink()
  {
    return $this->pscServiceAttachmentLink;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(PoolNodeConfig::class, 'Google_Service_SQLAdmin_PoolNodeConfig');
