<?php


namespace Google\Service\BigQueryReservation;

class SplitCapacityCommitmentResponse extends \Google\Model
{
  protected $firstType = CapacityCommitment::class;
  protected $firstDataType = '';
  protected $secondType = CapacityCommitment::class;
  protected $secondDataType = '';

  
  public function setFirst(CapacityCommitment $first)
  {
    $this->first = $first;
  }
  
  public function getFirst()
  {
    return $this->first;
  }
  
  public function setSecond(CapacityCommitment $second)
  {
    $this->second = $second;
  }
  
  public function getSecond()
  {
    return $this->second;
  }
}


class_alias(SplitCapacityCommitmentResponse::class, 'Google_Service_BigQueryReservation_SplitCapacityCommitmentResponse');
