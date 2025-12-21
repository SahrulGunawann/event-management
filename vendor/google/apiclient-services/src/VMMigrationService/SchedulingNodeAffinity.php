<?php


namespace Google\Service\VMMigrationService;

class SchedulingNodeAffinity extends \Google\Collection
{
  
  public const OPERATOR_OPERATOR_UNSPECIFIED = 'OPERATOR_UNSPECIFIED';
  
  public const OPERATOR_IN = 'IN';
  
  public const OPERATOR_NOT_IN = 'NOT_IN';
  protected $collection_key = 'values';
  
  public $key;
  
  public $operator;
  
  public $values;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setOperator($operator)
  {
    $this->operator = $operator;
  }
  
  public function getOperator()
  {
    return $this->operator;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(SchedulingNodeAffinity::class, 'Google_Service_VMMigrationService_SchedulingNodeAffinity');
