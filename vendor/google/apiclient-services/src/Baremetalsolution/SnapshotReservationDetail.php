<?php


namespace Google\Service\Baremetalsolution;

class SnapshotReservationDetail extends \Google\Model
{
  
  public $reservedSpaceGib;
  
  public $reservedSpacePercent;
  
  public $reservedSpaceRemainingGib;
  
  public $reservedSpaceUsedPercent;

  
  public function setReservedSpaceGib($reservedSpaceGib)
  {
    $this->reservedSpaceGib = $reservedSpaceGib;
  }
  
  public function getReservedSpaceGib()
  {
    return $this->reservedSpaceGib;
  }
  
  public function setReservedSpacePercent($reservedSpacePercent)
  {
    $this->reservedSpacePercent = $reservedSpacePercent;
  }
  
  public function getReservedSpacePercent()
  {
    return $this->reservedSpacePercent;
  }
  
  public function setReservedSpaceRemainingGib($reservedSpaceRemainingGib)
  {
    $this->reservedSpaceRemainingGib = $reservedSpaceRemainingGib;
  }
  
  public function getReservedSpaceRemainingGib()
  {
    return $this->reservedSpaceRemainingGib;
  }
  
  public function setReservedSpaceUsedPercent($reservedSpaceUsedPercent)
  {
    $this->reservedSpaceUsedPercent = $reservedSpaceUsedPercent;
  }
  
  public function getReservedSpaceUsedPercent()
  {
    return $this->reservedSpaceUsedPercent;
  }
}


class_alias(SnapshotReservationDetail::class, 'Google_Service_Baremetalsolution_SnapshotReservationDetail');
