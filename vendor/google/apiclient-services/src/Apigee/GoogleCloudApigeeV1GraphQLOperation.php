<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1GraphQLOperation extends \Google\Collection
{
  protected $collection_key = 'operationTypes';
  
  public $operation;
  
  public $operationTypes;

  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setOperationTypes($operationTypes)
  {
    $this->operationTypes = $operationTypes;
  }
  
  public function getOperationTypes()
  {
    return $this->operationTypes;
  }
}


class_alias(GoogleCloudApigeeV1GraphQLOperation::class, 'Google_Service_Apigee_GoogleCloudApigeeV1GraphQLOperation');
