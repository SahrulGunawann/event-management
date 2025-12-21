<?php


namespace Google\Service\NetworkSecurity;

class InterceptEndpointGroupAssociation extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_CLOSED = 'CLOSED';
  
  public const STATE_OUT_OF_SYNC = 'OUT_OF_SYNC';
  
  public const STATE_DELETE_FAILED = 'DELETE_FAILED';
  protected $collection_key = 'locationsDetails';
  
  public $createTime;
  
  public $interceptEndpointGroup;
  
  public $labels;
  protected $locationsType = InterceptLocation::class;
  protected $locationsDataType = 'array';
  protected $locationsDetailsType = InterceptEndpointGroupAssociationLocationDetails::class;
  protected $locationsDetailsDataType = 'array';
  
  public $name;
  
  public $network;
  
  public $reconciling;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInterceptEndpointGroup($interceptEndpointGroup)
  {
    $this->interceptEndpointGroup = $interceptEndpointGroup;
  }
  
  public function getInterceptEndpointGroup()
  {
    return $this->interceptEndpointGroup;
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
  
  public function setLocationsDetails($locationsDetails)
  {
    $this->locationsDetails = $locationsDetails;
  }
  
  public function getLocationsDetails()
  {
    return $this->locationsDetails;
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
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(InterceptEndpointGroupAssociation::class, 'Google_Service_NetworkSecurity_InterceptEndpointGroupAssociation');
