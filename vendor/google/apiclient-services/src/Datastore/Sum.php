<?php


namespace Google\Service\Datastore;

class Sum extends \Google\Model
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


class_alias(Sum::class, 'Google_Service_Datastore_Sum');
