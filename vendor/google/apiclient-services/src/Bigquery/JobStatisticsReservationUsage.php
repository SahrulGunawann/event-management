<?php


namespace Google\Service\Bigquery;

class JobStatisticsReservationUsage extends \Google\Model
{
  
  public $name;
  
  public $slotMs;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSlotMs($slotMs)
  {
    $this->slotMs = $slotMs;
  }
  
  public function getSlotMs()
  {
    return $this->slotMs;
  }
}


class_alias(JobStatisticsReservationUsage::class, 'Google_Service_Bigquery_JobStatisticsReservationUsage');
