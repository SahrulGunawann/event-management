<?php


namespace Google\Service\CloudDeploy;

class TimeWindows extends \Google\Collection
{
  protected $collection_key = 'weeklyWindows';
  protected $oneTimeWindowsType = OneTimeWindow::class;
  protected $oneTimeWindowsDataType = 'array';
  
  public $timeZone;
  protected $weeklyWindowsType = WeeklyWindow::class;
  protected $weeklyWindowsDataType = 'array';

  
  public function setOneTimeWindows($oneTimeWindows)
  {
    $this->oneTimeWindows = $oneTimeWindows;
  }
  
  public function getOneTimeWindows()
  {
    return $this->oneTimeWindows;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
  
  public function setWeeklyWindows($weeklyWindows)
  {
    $this->weeklyWindows = $weeklyWindows;
  }
  
  public function getWeeklyWindows()
  {
    return $this->weeklyWindows;
  }
}


class_alias(TimeWindows::class, 'Google_Service_CloudDeploy_TimeWindows');
