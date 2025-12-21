<?php


namespace Google\Service\Networkconnectivity;

class ServiceConnectionPolicy extends \Google\Collection
{
  
  public const INFRASTRUCTURE_INFRASTRUCTURE_UNSPECIFIED = 'INFRASTRUCTURE_UNSPECIFIED';
  
  public const INFRASTRUCTURE_PSC = 'PSC';
  protected $collection_key = 'pscConnections';
  protected $autoCreatedSubnetInfoType = AutoCreatedSubnetworkInfo::class;
  protected $autoCreatedSubnetInfoDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $infrastructure;
  
  public $labels;
  
  public $name;
  
  public $network;
  protected $pscConfigType = PscConfig::class;
  protected $pscConfigDataType = '';
  protected $pscConnectionsType = PscConnection::class;
  protected $pscConnectionsDataType = 'array';
  
  public $serviceClass;
  
  public $updateTime;

  
  public function setAutoCreatedSubnetInfo(AutoCreatedSubnetworkInfo $autoCreatedSubnetInfo)
  {
    $this->autoCreatedSubnetInfo = $autoCreatedSubnetInfo;
  }
  
  public function getAutoCreatedSubnetInfo()
  {
    return $this->autoCreatedSubnetInfo;
  }
  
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInfrastructure($infrastructure)
  {
    $this->infrastructure = $infrastructure;
  }
  
  public function getInfrastructure()
  {
    return $this->infrastructure;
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
  
  public function setPscConfig(PscConfig $pscConfig)
  {
    $this->pscConfig = $pscConfig;
  }
  
  public function getPscConfig()
  {
    return $this->pscConfig;
  }
  
  public function setPscConnections($pscConnections)
  {
    $this->pscConnections = $pscConnections;
  }
  
  public function getPscConnections()
  {
    return $this->pscConnections;
  }
  
  public function setServiceClass($serviceClass)
  {
    $this->serviceClass = $serviceClass;
  }
  
  public function getServiceClass()
  {
    return $this->serviceClass;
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


class_alias(ServiceConnectionPolicy::class, 'Google_Service_Networkconnectivity_ServiceConnectionPolicy');
