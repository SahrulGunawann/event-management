<?php


namespace Google\Service\Spanner;

class PartitionEndRecord extends \Google\Model
{
  
  public $endTimestamp;
  
  public $partitionToken;
  
  public $recordSequence;

  
  public function setEndTimestamp($endTimestamp)
  {
    $this->endTimestamp = $endTimestamp;
  }
  
  public function getEndTimestamp()
  {
    return $this->endTimestamp;
  }
  
  public function setPartitionToken($partitionToken)
  {
    $this->partitionToken = $partitionToken;
  }
  
  public function getPartitionToken()
  {
    return $this->partitionToken;
  }
  
  public function setRecordSequence($recordSequence)
  {
    $this->recordSequence = $recordSequence;
  }
  
  public function getRecordSequence()
  {
    return $this->recordSequence;
  }
}


class_alias(PartitionEndRecord::class, 'Google_Service_Spanner_PartitionEndRecord');
