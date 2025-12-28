<?php


namespace Google\Service\DatabaseMigrationService;

class SqlIpConfig extends \Google\Collection
{
  protected $collection_key = 'authorizedNetworks';
  
  public $allocatedIpRange;
  protected $authorizedNetworksType = SqlAclEntry::class;
  protected $authorizedNetworksDataType = 'array';
  
  public $enableIpv4;
  
  public $privateNetwork;
  
  public $requireSsl;

  
  public function setAllocatedIpRange($allocatedIpRange)
  {
    $this->allocatedIpRange = $allocatedIpRange;
  }
  
  public function getAllocatedIpRange()
  {
    return $this->allocatedIpRange;
  }
  
  public function setAuthorizedNetworks($authorizedNetworks)
  {
    $this->authorizedNetworks = $authorizedNetworks;
  }
  
  public function getAuthorizedNetworks()
  {
    return $this->authorizedNetworks;
  }
  
  public function setEnableIpv4($enableIpv4)
  {
    $this->enableIpv4 = $enableIpv4;
  }
  
  public function getEnableIpv4()
  {
    return $this->enableIpv4;
  }
  
  public function setPrivateNetwork($privateNetwork)
  {
    $this->privateNetwork = $privateNetwork;
  }
  
  public function getPrivateNetwork()
  {
    return $this->privateNetwork;
  }
  
  public function setRequireSsl($requireSsl)
  {
    $this->requireSsl = $requireSsl;
  }
  
  public function getRequireSsl()
  {
    return $this->requireSsl;
  }
}


class_alias(SqlIpConfig::class, 'Google_Service_DatabaseMigrationService_SqlIpConfig');
