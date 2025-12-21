<?php


namespace Google\Service\Datastore;

class GoogleDatastoreAdminV1IndexedProperty extends \Google\Model
{
  
  public const DIRECTION_DIRECTION_UNSPECIFIED = 'DIRECTION_UNSPECIFIED';
  
  public const DIRECTION_ASCENDING = 'ASCENDING';
  
  public const DIRECTION_DESCENDING = 'DESCENDING';
  
  public $direction;
  
  public $name;

  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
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


class_alias(GoogleDatastoreAdminV1IndexedProperty::class, 'Google_Service_Datastore_GoogleDatastoreAdminV1IndexedProperty');
