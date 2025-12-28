<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1WeightedSchemaProperty extends \Google\Collection
{
  protected $collection_key = 'propertyNames';
  
  public $documentSchemaName;
  
  public $propertyNames;

  
  public function setDocumentSchemaName($documentSchemaName)
  {
    $this->documentSchemaName = $documentSchemaName;
  }
  
  public function getDocumentSchemaName()
  {
    return $this->documentSchemaName;
  }
  
  public function setPropertyNames($propertyNames)
  {
    $this->propertyNames = $propertyNames;
  }
  
  public function getPropertyNames()
  {
    return $this->propertyNames;
  }
}


class_alias(GoogleCloudContentwarehouseV1WeightedSchemaProperty::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1WeightedSchemaProperty');
