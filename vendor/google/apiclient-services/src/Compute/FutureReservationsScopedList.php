<?php


namespace Google\Service\Compute;

class FutureReservationsScopedList extends \Google\Collection
{
  protected $collection_key = 'futureReservations';
  protected $futureReservationsType = FutureReservation::class;
  protected $futureReservationsDataType = 'array';
  protected $warningType = FutureReservationsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setFutureReservations($futureReservations)
  {
    $this->futureReservations = $futureReservations;
  }
  
  public function getFutureReservations()
  {
    return $this->futureReservations;
  }
  
  public function setWarning(FutureReservationsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(FutureReservationsScopedList::class, 'Google_Service_Compute_FutureReservationsScopedList');
