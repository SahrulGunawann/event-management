<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnection extends \Google\Collection
{
  protected $collection_key = 'connectors';
  protected $applicationEndpointType = GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnectionApplicationEndpoint::class;
  protected $applicationEndpointDataType = '';
  
  public $connectors;
  
  public $createTime;
  
  public $displayName;
  protected $gatewayType = GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnectionGateway::class;
  protected $gatewayDataType = '';
  
  public $labels;
  
  public $name;
  
  public $state;
  
  public $type;
  
  public $uid;
  
  public $updateTime;

  
  public function setApplicationEndpoint(GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnectionApplicationEndpoint $applicationEndpoint)
  {
    $this->applicationEndpoint = $applicationEndpoint;
  }
  
  public function getApplicationEndpoint()
  {
    return $this->applicationEndpoint;
  }
  
  public function setConnectors($connectors)
  {
    $this->connectors = $connectors;
  }
  
  public function getConnectors()
  {
    return $this->connectors;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGateway(GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnectionGateway $gateway)
  {
    $this->gateway = $gateway;
  }
  
  public function getGateway()
  {
    return $this->gateway;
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
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnection::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectionsV1alphaAppConnection');
