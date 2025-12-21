<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1PropertyDefinitionSchemaSource extends \Google\Model
{
  
  public $name;
  
  public $processorType;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProcessorType($processorType)
  {
    $this->processorType = $processorType;
  }
  
  public function getProcessorType()
  {
    return $this->processorType;
  }
}


class_alias(GoogleCloudContentwarehouseV1PropertyDefinitionSchemaSource::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1PropertyDefinitionSchemaSource');
