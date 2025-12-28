<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaCollection extends \Google\Model
{
  
  public $createTime;
  protected $dataConnectorType = GoogleCloudDiscoveryengineV1alphaDataConnector::class;
  protected $dataConnectorDataType = '';
  
  public $displayName;
  
  public $name;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataConnector(GoogleCloudDiscoveryengineV1alphaDataConnector $dataConnector)
  {
    $this->dataConnector = $dataConnector;
  }
  
  public function getDataConnector()
  {
    return $this->dataConnector;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaCollection::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaCollection');
