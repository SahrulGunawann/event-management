<?php


namespace Google\Service\BigQueryReservation;

class ListReservationGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'reservationGroups';
  
  public $nextPageToken;
  protected $reservationGroupsType = ReservationGroup::class;
  protected $reservationGroupsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReservationGroups($reservationGroups)
  {
    $this->reservationGroups = $reservationGroups;
  }
  
  public function getReservationGroups()
  {
    return $this->reservationGroups;
  }
}


class_alias(ListReservationGroupsResponse::class, 'Google_Service_BigQueryReservation_ListReservationGroupsResponse');
