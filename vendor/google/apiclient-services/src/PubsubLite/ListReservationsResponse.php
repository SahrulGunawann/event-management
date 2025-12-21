<?php


namespace Google\Service\PubsubLite;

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


class_alias(ListReservationsResponse::class, 'Google_Service_PubsubLite_ListReservationsResponse');
