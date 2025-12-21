<?php


namespace Google\Service\PubsubLite;

class RetentionConfig extends \Google\Model
{
  
  public $perPartitionBytes;
  
  public $period;

  
  public function setPerPartitionBytes($perPartitionBytes)
  {
    $this->perPartitionBytes = $perPartitionBytes;
  }
  
  public function getPerPartitionBytes()
  {
    return $this->perPartitionBytes;
  }
  
  public function setPeriod($period)
  {
    $this->period = $period;
  }
  
  public function getPeriod()
  {
    return $this->period;
  }
}


class_alias(RetentionConfig::class, 'Google_Service_PubsubLite_RetentionConfig');
