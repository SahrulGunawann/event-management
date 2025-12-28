<?php


namespace Google\Service\StorageBatchOperations;

class PutObjectHold extends \Google\Model
{
  
  public const EVENT_BASED_HOLD_HOLD_STATUS_UNSPECIFIED = 'HOLD_STATUS_UNSPECIFIED';
  
  public const EVENT_BASED_HOLD_SET = 'SET';
  
  public const EVENT_BASED_HOLD_UNSET = 'UNSET';
  
  public const TEMPORARY_HOLD_HOLD_STATUS_UNSPECIFIED = 'HOLD_STATUS_UNSPECIFIED';
  
  public const TEMPORARY_HOLD_SET = 'SET';
  
  public const TEMPORARY_HOLD_UNSET = 'UNSET';
  
  public $eventBasedHold;
  
  public $temporaryHold;

  
  public function setEventBasedHold($eventBasedHold)
  {
    $this->eventBasedHold = $eventBasedHold;
  }
  
  public function getEventBasedHold()
  {
    return $this->eventBasedHold;
  }
  
  public function setTemporaryHold($temporaryHold)
  {
    $this->temporaryHold = $temporaryHold;
  }
  
  public function getTemporaryHold()
  {
    return $this->temporaryHold;
  }
}


class_alias(PutObjectHold::class, 'Google_Service_StorageBatchOperations_PutObjectHold');
