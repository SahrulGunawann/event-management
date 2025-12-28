<?php


namespace Google\Service\Datastore;

class Projection extends \Google\Model
{
  protected $propertyType = PropertyReference::class;
  protected $propertyDataType = '';

  
  public function setProperty(PropertyReference $property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(Projection::class, 'Google_Service_Datastore_Projection');
