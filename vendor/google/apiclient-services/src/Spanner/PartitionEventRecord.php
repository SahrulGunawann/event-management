<?php


namespace Google\Service\Spanner;

class PartitionEventRecord extends \Google\Collection
{
  protected $collection_key = 'moveOutEvents';
  
  public $commitTimestamp;
  protected $moveInEventsType = MoveInEvent::class;
  protected $moveInEventsDataType = 'array';
  protected $moveOutEventsType = MoveOutEvent::class;
  protected $moveOutEventsDataType = 'array';
  
  public $partitionToken;
  
  public $recordSequence;

  
  public function setCommitTimestamp($commitTimestamp)
  {
    $this->commitTimestamp = $commitTimestamp;
  }
  
  public function getCommitTimestamp()
  {
    return $this->commitTimestamp;
  }
  
  public function setMoveInEvents($moveInEvents)
  {
    $this->moveInEvents = $moveInEvents;
  }
  
  public function getMoveInEvents()
  {
    return $this->moveInEvents;
  }
  
  public function setMoveOutEvents($moveOutEvents)
  {
    $this->moveOutEvents = $moveOutEvents;
  }
  
  public function getMoveOutEvents()
  {
    return $this->moveOutEvents;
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


class_alias(PartitionEventRecord::class, 'Google_Service_Spanner_PartitionEventRecord');
