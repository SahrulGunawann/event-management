<?php


namespace Google\Service\Backupdr;

class BackupWindow extends \Google\Model
{
  
  public $endHourOfDay;
  
  public $startHourOfDay;

  
  public function setEndHourOfDay($endHourOfDay)
  {
    $this->endHourOfDay = $endHourOfDay;
  }
  
  public function getEndHourOfDay()
  {
    return $this->endHourOfDay;
  }
  
  public function setStartHourOfDay($startHourOfDay)
  {
    $this->startHourOfDay = $startHourOfDay;
  }
  
  public function getStartHourOfDay()
  {
    return $this->startHourOfDay;
  }
}


class_alias(BackupWindow::class, 'Google_Service_Backupdr_BackupWindow');
