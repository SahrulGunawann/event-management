<?php


namespace Google\Service\CloudSearch;

class StructuredDataObject extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $propertiesType = NamedProperty::class;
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


class_alias(StructuredDataObject::class, 'Google_Service_CloudSearch_StructuredDataObject');
