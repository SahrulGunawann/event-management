<?php


namespace Google\Service\SecurityPosture;

class CustomOutputSpec extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $propertiesType = Property::class;
  protected $propertiesDataType = 'array';

  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(CustomOutputSpec::class, 'Google_Service_SecurityPosture_CustomOutputSpec');
