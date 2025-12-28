<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1Properties extends \Google\Collection
{
  protected $collection_key = 'property';
  protected $propertyType = GoogleCloudApigeeV1Property::class;
  protected $propertyDataType = 'array';

  
  public function setProperty($property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
}


class_alias(GoogleCloudApigeeV1Properties::class, 'Google_Service_Apigee_GoogleCloudApigeeV1Properties');
