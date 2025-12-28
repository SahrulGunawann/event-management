<?php


namespace Google\Service\Compute;

class ReservationAdvancedDeploymentControl extends \Google\Model
{
  
  public const RESERVATION_OPERATIONAL_MODE_ALL_CAPACITY = 'ALL_CAPACITY';
  
  public const RESERVATION_OPERATIONAL_MODE_HIGHLY_AVAILABLE_CAPACITY = 'HIGHLY_AVAILABLE_CAPACITY';
  public const RESERVATION_OPERATIONAL_MODE_RESERVATION_OPERATIONAL_MODE_UNSPECIFIED = 'RESERVATION_OPERATIONAL_MODE_UNSPECIFIED';
  
  public $reservationOperationalMode;

  
  public function setReservationOperationalMode($reservationOperationalMode)
  {
    $this->reservationOperationalMode = $reservationOperationalMode;
  }
  
  public function getReservationOperationalMode()
  {
    return $this->reservationOperationalMode;
  }
}


class_alias(ReservationAdvancedDeploymentControl::class, 'Google_Service_Compute_ReservationAdvancedDeploymentControl');
