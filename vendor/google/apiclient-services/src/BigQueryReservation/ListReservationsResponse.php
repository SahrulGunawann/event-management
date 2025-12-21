<?php


namespace Google\Service\BigQueryReservation;

class ListReservationsResponse extends \Google\Collection
{
  protected $collection_key = 'reservations';
  
  public $nextPageToken;
  protected $reservationsType = Reservation::class;
  protected $reservationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReservations($reservations)
  {
    $this->reservations = $reservations;
  }
  
  public function getReservations()
  {
    return $this->reservations;
  }
}


class_alias(ListReservationsResponse::class, 'Google_Service_BigQueryReservation_ListReservationsResponse');
