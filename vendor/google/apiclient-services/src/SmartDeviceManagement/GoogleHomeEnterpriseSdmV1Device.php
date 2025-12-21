<?php


namespace Google\Service\SmartDeviceManagement;

class GoogleHomeEnterpriseSdmV1Device extends \Google\Collection
{
  protected $collection_key = 'parentRelations';
  
  public $name;
  protected $parentRelationsType = GoogleHomeEnterpriseSdmV1ParentRelation::class;
  protected $parentRelationsDataType = 'array';
  
  public $traits;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentRelations($parentRelations)
  {
    $this->parentRelations = $parentRelations;
  }
  
  public function getParentRelations()
  {
    return $this->parentRelations;
  }
  
  public function setTraits($traits)
  {
    $this->traits = $traits;
  }
  
  public function getTraits()
  {
    return $this->traits;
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


class_alias(GoogleHomeEnterpriseSdmV1Device::class, 'Google_Service_SmartDeviceManagement_GoogleHomeEnterpriseSdmV1Device');
