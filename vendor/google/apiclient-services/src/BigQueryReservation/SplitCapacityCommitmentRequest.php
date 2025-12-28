<?php


namespace Google\Service\BigQueryReservation;

class SplitCapacityCommitmentRequest extends \Google\Model
{
  
  public $slotCount;

  
  public function setSlotCount($slotCount)
  {
    $this->slotCount = $slotCount;
  }
  
  public function getSlotCount()
  {
    return $this->slotCount;
  }
}


class_alias(SplitCapacityCommitmentRequest::class, 'Google_Service_BigQueryReservation_SplitCapacityCommitmentRequest');
