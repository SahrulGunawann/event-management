<?php


namespace Google\Service\Spanner;

class PartitionStartRecord extends \Google\Collection
{
  protected $collection_key = 'partitionTokens';
  
  public $partitionTokens;
  
  public $recordSequence;
  
  public $startTimestamp;

  
  public function setPartitionTokens($partitionTokens)
  {
    $this->partitionTokens = $partitionTokens;
  }
  
  public function getPartitionTokens()
  {
    return $this->partitionTokens;
  }
  
  public function setRecordSequence($recordSequence)
  {
    $this->recordSequence = $recordSequence;
  }
  
  public function getRecordSequence()
  {
    return $this->recordSequence;
  }
  
  public function setStartTimestamp($startTimestamp)
  {
    $this->startTimestamp = $startTimestamp;
  }
  
  public function getStartTimestamp()
  {
    return $this->startTimestamp;
  }
}


class_alias(PartitionStartRecord::class, 'Google_Service_Spanner_PartitionStartRecord');
