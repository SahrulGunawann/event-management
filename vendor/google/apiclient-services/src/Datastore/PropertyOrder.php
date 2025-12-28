<?php


namespace Google\Service\Datastore;

class PropertyOrder extends \Google\Model
{
  
  public const DIRECTION_DIRECTION_UNSPECIFIED = 'DIRECTION_UNSPECIFIED';
  
  public const DIRECTION_ASCENDING = 'ASCENDING';
  
  public const DIRECTION_DESCENDING = 'DESCENDING';
  
  public $direction;
  protected $propertyType = PropertyReference::class;
  protected $propertyDataType = '';

  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
  
  public function setProperty(PropertyReference $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(PropertyOrder::class, 'Google_Service_Datastore_PropertyOrder');
