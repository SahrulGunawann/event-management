<?php


namespace Google\Service\Backupdr;

class AllocationAffinity extends \Google\Collection
{
  
  public const CONSUME_RESERVATION_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const CONSUME_RESERVATION_TYPE_NO_RESERVATION = 'NO_RESERVATION';
  
  public const CONSUME_RESERVATION_TYPE_ANY_RESERVATION = 'ANY_RESERVATION';
  
  public const CONSUME_RESERVATION_TYPE_SPECIFIC_RESERVATION = 'SPECIFIC_RESERVATION';
  protected $collection_key = 'values';
  
  public $consumeReservationType;
  
  public $key;
  
  public $values;

  
  public function setConsumeReservationType($consumeReservationType)
  {
    $this->consumeReservationType = $consumeReservationType;
  }
  
  public function getConsumeReservationType()
  {
    return $this->consumeReservationType;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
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


class_alias(AllocationAffinity::class, 'Google_Service_Backupdr_AllocationAffinity');
