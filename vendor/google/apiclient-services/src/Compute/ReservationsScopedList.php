<?php


namespace Google\Service\Compute;

class ReservationsScopedList extends \Google\Collection
{
  protected $collection_key = 'reservations';
  protected $reservationsType = Reservation::class;
  protected $reservationsDataType = 'array';
  protected $warningType = ReservationsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setReservations($reservations)
  {
    $this->reservations = $reservations;
  }
  
  public function getReservations()
  {
    return $this->reservations;
  }
  
  public function setWarning(ReservationsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(ReservationsScopedList::class, 'Google_Service_Compute_ReservationsScopedList');
