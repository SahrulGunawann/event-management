<?php


namespace Google\Service\ManagedKafka;

class ConsumerTopicMetadata extends \Google\Model
{
  protected $partitionsType = ConsumerPartitionMetadata::class;
  protected $partitionsDataType = 'map';

  
  public function setPartitions($partitions)
  {
    $this->partitions = $partitions;
  }
  
  public function getPartitions()
  {
    return $this->partitions;
  }
}


class_alias(ConsumerTopicMetadata::class, 'Google_Service_ManagedKafka_ConsumerTopicMetadata');
