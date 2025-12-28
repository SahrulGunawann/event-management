<?php


namespace Google\Service\CloudHealthcare;

class RollbackFhirResourceFilteringFields extends \Google\Collection
{
  protected $collection_key = 'operationIds';
  
  public $metadataFilter;
  
  public $operationIds;

  
  public function setMetadataFilter($metadataFilter)
  {
    $this->metadataFilter = $metadataFilter;
  }
  
  public function getMetadataFilter()
  {
    return $this->metadataFilter;
  }
  
  public function setOperationIds($operationIds)
  {
    $this->operationIds = $operationIds;
  }
  
  public function getOperationIds()
  {
    return $this->operationIds;
  }
}


class_alias(RollbackFhirResourceFilteringFields::class, 'Google_Service_CloudHealthcare_RollbackFhirResourceFilteringFields');
