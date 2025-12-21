<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2IntentClassificationConfigInlineForceIntent extends \Google\Model
{
  
  public const OPERATION_OPERATION_UNSPECIFIED = 'OPERATION_UNSPECIFIED';
  
  public const OPERATION_EXACT_MATCH = 'EXACT_MATCH';
  
  public const OPERATION_CONTAINS = 'CONTAINS';
  
  public $intentType;
  
  public $operation;
  
  public $query;

  
  public function setIntentType($intentType)
  {
    $this->intentType = $intentType;
  }
  
  public function getIntentType()
  {
    return $this->intentType;
  }
  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(GoogleCloudRetailV2IntentClassificationConfigInlineForceIntent::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2IntentClassificationConfigInlineForceIntent');
