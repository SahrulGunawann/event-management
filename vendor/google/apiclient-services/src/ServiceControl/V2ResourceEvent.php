<?php


namespace Google\Service\ServiceControl;

class V2ResourceEvent extends \Google\Model
{
  
  public const PATH_API_PATH_UNSPECIFIED = 'API_PATH_UNSPECIFIED';
  
  public const PATH_REQUEST = 'REQUEST';
  
  public const PATH_RESPONSE = 'RESPONSE';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_CREATE = 'CREATE';
  
  public const TYPE_UPDATE = 'UPDATE';
  
  public const TYPE_DELETE = 'DELETE';
  
  public const TYPE_UNDELETE = 'UNDELETE';
  
  public $contextId;
  
  public $destinations;
  protected $parentType = ServicecontrolResource::class;
  protected $parentDataType = '';
  
  public $path;
  
  public $payload;
  protected $resourceType = ServicecontrolResource::class;
  protected $resourceDataType = '';
  
  public $type;

  
  public function setContextId($contextId)
  {
    $this->contextId = $contextId;
  }
  
  public function getContextId()
  {
    return $this->contextId;
  }
  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setParent(ServicecontrolResource $parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
  
  public function setResource(ServicecontrolResource $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(V2ResourceEvent::class, 'Google_Service_ServiceControl_V2ResourceEvent');
