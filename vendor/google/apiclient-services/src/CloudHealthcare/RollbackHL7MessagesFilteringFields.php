<?php


namespace Google\Service\CloudHealthcare;

class RollbackHL7MessagesFilteringFields extends \Google\Collection
{
  protected $collection_key = 'operationIds';
  
  public $operationIds;

  
  public function setOperationIds($operationIds)
  {
    $this->operationIds = $operationIds;
  }
  
  public function getOperationIds()
  {
    return $this->operationIds;
  }
}


class_alias(RollbackHL7MessagesFilteringFields::class, 'Google_Service_CloudHealthcare_RollbackHL7MessagesFilteringFields');
