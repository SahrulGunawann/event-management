<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ProcessorInfo extends \Google\Model
{
  
  public $documentType;
  
  public $processorName;
  
  public $schemaName;

  
  public function setDocumentType($documentType)
  {
    $this->documentType = $documentType;
  }
  
  public function getDocumentType()
  {
    return $this->documentType;
  }
  
  public function setProcessorName($processorName)
  {
    $this->processorName = $processorName;
  }
  
  public function getProcessorName()
  {
    return $this->processorName;
  }
  
  public function setSchemaName($schemaName)
  {
    $this->schemaName = $schemaName;
  }
  
  public function getSchemaName()
  {
    return $this->schemaName;
  }
}


class_alias(GoogleCloudContentwarehouseV1ProcessorInfo::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ProcessorInfo');
