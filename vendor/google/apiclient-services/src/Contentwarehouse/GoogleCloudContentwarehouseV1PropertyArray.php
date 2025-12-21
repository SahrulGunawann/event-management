<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1PropertyArray extends \Google\Collection
{
  protected $collection_key = 'properties';
  protected $propertiesType = GoogleCloudContentwarehouseV1Property::class;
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


class_alias(GoogleCloudContentwarehouseV1PropertyArray::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1PropertyArray');
