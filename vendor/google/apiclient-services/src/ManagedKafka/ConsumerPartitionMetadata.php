<?php


namespace Google\Service\ManagedKafka;

class ConsumerPartitionMetadata extends \Google\Model
{
  
  public $metadata;
  
  public $offset;

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setOffset($offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
}


class_alias(ConsumerPartitionMetadata::class, 'Google_Service_ManagedKafka_ConsumerPartitionMetadata');
