<?php


namespace Google\Service\AnalyticsData;

class MinuteRange extends \Google\Model
{
  
  public $endMinutesAgo;
  
  public $name;
  
  public $startMinutesAgo;

  
  public function setEndMinutesAgo($endMinutesAgo)
  {
    $this->endMinutesAgo = $endMinutesAgo;
  }
  
  public function getEndMinutesAgo()
  {
    return $this->endMinutesAgo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStartMinutesAgo($startMinutesAgo)
  {
    $this->startMinutesAgo = $startMinutesAgo;
  }
  
  public function getStartMinutesAgo()
  {
    return $this->startMinutesAgo;
  }
}


class_alias(MinuteRange::class, 'Google_Service_AnalyticsData_MinuteRange');
