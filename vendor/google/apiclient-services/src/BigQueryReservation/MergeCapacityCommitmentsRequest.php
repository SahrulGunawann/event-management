<?php


namespace Google\Service\BigQueryReservation;

class MergeCapacityCommitmentsRequest extends \Google\Collection
{
  protected $collection_key = 'capacityCommitmentIds';
  
  public $capacityCommitmentId;
  
  public $capacityCommitmentIds;

  
  public function setCapacityCommitmentId($capacityCommitmentId)
  {
    $this->capacityCommitmentId = $capacityCommitmentId;
  }
  
  public function getCapacityCommitmentId()
  {
    return $this->capacityCommitmentId;
  }
  
  public function setCapacityCommitmentIds($capacityCommitmentIds)
  {
    $this->capacityCommitmentIds = $capacityCommitmentIds;
  }
  
  public function getCapacityCommitmentIds()
  {
    return $this->capacityCommitmentIds;
  }
}


class_alias(MergeCapacityCommitmentsRequest::class, 'Google_Service_BigQueryReservation_MergeCapacityCommitmentsRequest');
