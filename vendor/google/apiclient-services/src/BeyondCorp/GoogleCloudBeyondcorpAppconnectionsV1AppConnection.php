<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectionsV1AppConnection extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_CREATED = 'CREATED';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_DOWN = 'DOWN';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_TCP_PROXY = 'TCP_PROXY';
  protected $collection_key = 'connectors';
  protected $applicationEndpointType = GoogleCloudBeyondcorpAppconnectionsV1AppConnectionApplicationEndpoint::class;
  protected $applicationEndpointDataType = '';
  
  public $connectors;
  
  public $createTime;
  
  public $displayName;
  protected $gatewayType = GoogleCloudBeyondcorpAppconnectionsV1AppConnectionGateway::class;
  protected $gatewayDataType = '';
  
  public $labels;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $type;
  
  public $uid;
  
  public $updateTime;

  
  public function setApplicationEndpoint(GoogleCloudBeyondcorpAppconnectionsV1AppConnectionApplicationEndpoint $applicationEndpoint)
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
  
  public function setGateway(GoogleCloudBeyondcorpAppconnectionsV1AppConnectionGateway $gateway)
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


class_alias(GoogleCloudBeyondcorpAppconnectionsV1AppConnection::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectionsV1AppConnection');
