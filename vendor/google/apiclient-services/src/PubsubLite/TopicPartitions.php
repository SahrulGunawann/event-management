<?php


namespace Google\Service\PubsubLite;

class TopicPartitions extends \Google\Model
{
  
  public $partitionCount;

  
  public function setPartitionCount($partitionCount)
  {
    $this->partitionCount = $partitionCount;
  }
  
  public function getPartitionCount()
  {
    return $this->partitionCount;
  }
}


class_alias(TopicPartitions::class, 'Google_Service_PubsubLite_TopicPartitions');
