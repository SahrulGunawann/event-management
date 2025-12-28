<?php


namespace Google\Service\Networkconnectivity;

class ServiceConnectionMap extends \Google\Collection
{
  
  public const INFRASTRUCTURE_INFRASTRUCTURE_UNSPECIFIED = 'INFRASTRUCTURE_UNSPECIFIED';
  
  public const INFRASTRUCTURE_PSC = 'PSC';
  protected $collection_key = 'producerPscConfigs';
  protected $consumerPscConfigsType = ConsumerPscConfig::class;
  protected $consumerPscConfigsDataType = 'array';
  protected $consumerPscConnectionsType = ConsumerPscConnection::class;
  protected $consumerPscConnectionsDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $infrastructure;
  
  public $labels;
  
  public $name;
  protected $producerPscConfigsType = ProducerPscConfig::class;
  protected $producerPscConfigsDataType = 'array';
  
  public $serviceClass;
  
  public $serviceClassUri;
  
  public $token;
  
  public $updateTime;

  
  public function setConsumerPscConfigs($consumerPscConfigs)
  {
    $this->consumerPscConfigs = $consumerPscConfigs;
  }
  
  public function getConsumerPscConfigs()
  {
    return $this->consumerPscConfigs;
  }
  
  public function setConsumerPscConnections($consumerPscConnections)
  {
    $this->consumerPscConnections = $consumerPscConnections;
  }
  
  public function getConsumerPscConnections()
  {
    return $this->consumerPscConnections;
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
  
  public function setProducerPscConfigs($producerPscConfigs)
  {
    $this->producerPscConfigs = $producerPscConfigs;
  }
  
  public function getProducerPscConfigs()
  {
    return $this->producerPscConfigs;
  }
  
  public function setServiceClass($serviceClass)
  {
    $this->serviceClass = $serviceClass;
  }
  
  public function getServiceClass()
  {
    return $this->serviceClass;
  }
  
  public function setServiceClassUri($serviceClassUri)
  {
    $this->serviceClassUri = $serviceClassUri;
  }
  
  public function getServiceClassUri()
  {
    return $this->serviceClassUri;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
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


class_alias(ServiceConnectionMap::class, 'Google_Service_Networkconnectivity_ServiceConnectionMap');
