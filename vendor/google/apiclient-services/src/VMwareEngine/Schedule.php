<?php


namespace Google\Service\VMwareEngine;

class Schedule extends \Google\Collection
{
  
  public const LAST_EDITOR_EDITOR_UNSPECIFIED = 'EDITOR_UNSPECIFIED';
  
  public const LAST_EDITOR_SYSTEM = 'SYSTEM';
  
  public const LAST_EDITOR_USER = 'USER';
  protected $collection_key = 'weeklyWindows';
  protected $constraintsType = Constraints::class;
  protected $constraintsDataType = '';
  protected $editWindowType = Interval::class;
  protected $editWindowDataType = '';
  
  public $lastEditor;
  
  public $startTime;
  protected $weeklyWindowsType = TimeWindow::class;
  protected $weeklyWindowsDataType = 'array';

  
  public function setConstraints(Constraints $constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
  public function setEditWindow(Interval $editWindow)
  {
    $this->editWindow = $editWindow;
  }
  
  public function getEditWindow()
  {
    return $this->editWindow;
  }
  
  public function setLastEditor($lastEditor)
  {
    $this->lastEditor = $lastEditor;
  }
  
  public function getLastEditor()
  {
    return $this->lastEditor;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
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


class_alias(Schedule::class, 'Google_Service_VMwareEngine_Schedule');
