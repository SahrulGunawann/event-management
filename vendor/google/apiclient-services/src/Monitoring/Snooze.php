<?php


namespace Google\Service\Monitoring;

class Snooze extends \Google\Model
{
  protected $criteriaType = Criteria::class;
  protected $criteriaDataType = '';
  
  public $displayName;
  protected $intervalType = TimeInterval::class;
  protected $intervalDataType = '';
  
  public $name;

  
  public function setCriteria(Criteria $criteria)
  {
    $this->criteria = $criteria;
  }
  
  public function getCriteria()
  {
    return $this->criteria;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setInterval(TimeInterval $interval)
  {
    $this->interval = $interval;
  }
  
  public function getInterval()
  {
    return $this->interval;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Snooze::class, 'Google_Service_Monitoring_Snooze');
