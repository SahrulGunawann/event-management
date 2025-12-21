<?php


namespace Google\Service\BigQueryReservation;

class ListCapacityCommitmentsResponse extends \Google\Collection
{
  protected $collection_key = 'capacityCommitments';
  protected $capacityCommitmentsType = CapacityCommitment::class;
  protected $capacityCommitmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCapacityCommitments($capacityCommitments)
  {
    $this->capacityCommitments = $capacityCommitments;
  }
  
  public function getCapacityCommitments()
  {
    return $this->capacityCommitments;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCapacityCommitmentsResponse::class, 'Google_Service_BigQueryReservation_ListCapacityCommitmentsResponse');
