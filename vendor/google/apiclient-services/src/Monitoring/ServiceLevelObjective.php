<?php


namespace Google\Service\Monitoring;

class ServiceLevelObjective extends \Google\Model
{
  
  public const CALENDAR_PERIOD_CALENDAR_PERIOD_UNSPECIFIED = 'CALENDAR_PERIOD_UNSPECIFIED';
  
  public const CALENDAR_PERIOD_DAY = 'DAY';
  
  public const CALENDAR_PERIOD_WEEK = 'WEEK';
  
  public const CALENDAR_PERIOD_FORTNIGHT = 'FORTNIGHT';
  
  public const CALENDAR_PERIOD_MONTH = 'MONTH';
  
  public const CALENDAR_PERIOD_QUARTER = 'QUARTER';
  
  public const CALENDAR_PERIOD_HALF = 'HALF';
  
  public const CALENDAR_PERIOD_YEAR = 'YEAR';
  
  public $calendarPeriod;
  
  public $displayName;
  
  public $goal;
  
  public $name;
  
  public $rollingPeriod;
  protected $serviceLevelIndicatorType = ServiceLevelIndicator::class;
  protected $serviceLevelIndicatorDataType = '';
  
  public $userLabels;

  
  public function setCalendarPeriod($calendarPeriod)
  {
    $this->calendarPeriod = $calendarPeriod;
  }
  
  public function getCalendarPeriod()
  {
    return $this->calendarPeriod;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  public function setGoal($goal)
  {
    $this->goal = $goal;
  }
  public function getGoal()
  {
    return $this->goal;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRollingPeriod($rollingPeriod)
  {
    $this->rollingPeriod = $rollingPeriod;
  }
  
  public function getRollingPeriod()
  {
    return $this->rollingPeriod;
  }
  
  public function setServiceLevelIndicator(ServiceLevelIndicator $serviceLevelIndicator)
  {
    $this->serviceLevelIndicator = $serviceLevelIndicator;
  }
  
  public function getServiceLevelIndicator()
  {
    return $this->serviceLevelIndicator;
  }
  
  public function setUserLabels($userLabels)
  {
    $this->userLabels = $userLabels;
  }
  
  public function getUserLabels()
  {
    return $this->userLabels;
  }
}


class_alias(ServiceLevelObjective::class, 'Google_Service_Monitoring_ServiceLevelObjective');
