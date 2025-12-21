<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1PropertyTypeOptions extends \Google\Collection
{
  protected $collection_key = 'propertyDefinitions';
  protected $propertyDefinitionsType = GoogleCloudContentwarehouseV1PropertyDefinition::class;
  protected $propertyDefinitionsDataType = 'array';

  
  public function setPropertyDefinitions($propertyDefinitions)
  {
    $this->propertyDefinitions = $propertyDefinitions;
  }
  
  public function getPropertyDefinitions()
  {
    return $this->propertyDefinitions;
  }
}


class_alias(GoogleCloudContentwarehouseV1PropertyTypeOptions::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1PropertyTypeOptions');
