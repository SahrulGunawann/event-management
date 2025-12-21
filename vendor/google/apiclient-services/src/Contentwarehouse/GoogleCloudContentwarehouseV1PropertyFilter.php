<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1PropertyFilter extends \Google\Model
{
  
  public $condition;
  
  public $documentSchemaName;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDocumentSchemaName($documentSchemaName)
  {
    $this->documentSchemaName = $documentSchemaName;
  }
  
  public function getDocumentSchemaName()
  {
    return $this->documentSchemaName;
  }
}


class_alias(GoogleCloudContentwarehouseV1PropertyFilter::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1PropertyFilter');
