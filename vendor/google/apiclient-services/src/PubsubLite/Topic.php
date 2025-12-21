<?php


namespace Google\Service\PubsubLite;

class Topic extends \Google\Model
{
  
  public $name;
  protected $partitionConfigType = PartitionConfig::class;
  protected $partitionConfigDataType = '';
  protected $reservationConfigType = ReservationConfig::class;
  protected $reservationConfigDataType = '';
  protected $retentionConfigType = RetentionConfig::class;
  protected $retentionConfigDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPartitionConfig(PartitionConfig $partitionConfig)
  {
    $this->partitionConfig = $partitionConfig;
  }
  
  public function getPartitionConfig()
  {
    return $this->partitionConfig;
  }
  
  public function setReservationConfig(ReservationConfig $reservationConfig)
  {
    $this->reservationConfig = $reservationConfig;
  }
  
  public function getReservationConfig()
  {
    return $this->reservationConfig;
  }
  
  public function setRetentionConfig(RetentionConfig $retentionConfig)
  {
    $this->retentionConfig = $retentionConfig;
  }
  
  public function getRetentionConfig()
  {
    return $this->retentionConfig;
  }
}


class_alias(Topic::class, 'Google_Service_PubsubLite_Topic');
