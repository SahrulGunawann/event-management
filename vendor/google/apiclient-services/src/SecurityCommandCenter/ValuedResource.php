<?php


namespace Google\Service\SecurityCommandCenter;

class ValuedResource extends \Google\Collection
{
  
  public const RESOURCE_VALUE_RESOURCE_VALUE_UNSPECIFIED = 'RESOURCE_VALUE_UNSPECIFIED';
  
  public const RESOURCE_VALUE_RESOURCE_VALUE_LOW = 'RESOURCE_VALUE_LOW';
  
  public const RESOURCE_VALUE_RESOURCE_VALUE_MEDIUM = 'RESOURCE_VALUE_MEDIUM';
  
  public const RESOURCE_VALUE_RESOURCE_VALUE_HIGH = 'RESOURCE_VALUE_HIGH';
  protected $collection_key = 'resourceValueConfigsUsed';
  
  public $displayName;
  
  public $exposedScore;
  
  public $name;
  
  public $resource;
  
  public $resourceType;
  
  public $resourceValue;
  protected $resourceValueConfigsUsedType = ResourceValueConfigMetadata::class;
  protected $resourceValueConfigsUsedDataType = 'array';

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  public function setExposedScore($exposedScore)
  {
    $this->exposedScore = $exposedScore;
  }
  public function getExposedScore()
  {
    return $this->exposedScore;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setResourceValue($resourceValue)
  {
    $this->resourceValue = $resourceValue;
  }
  
  public function getResourceValue()
  {
    return $this->resourceValue;
  }
  
  public function setResourceValueConfigsUsed($resourceValueConfigsUsed)
  {
    $this->resourceValueConfigsUsed = $resourceValueConfigsUsed;
  }
  
  public function getResourceValueConfigsUsed()
  {
    return $this->resourceValueConfigsUsed;
  }
}


class_alias(ValuedResource::class, 'Google_Service_SecurityCommandCenter_ValuedResource');
