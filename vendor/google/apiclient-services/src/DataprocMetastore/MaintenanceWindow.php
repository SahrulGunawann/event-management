<?php


namespace Google\Service\DataprocMetastore;

class MaintenanceWindow extends \Google\Model
{
  
  public $dayOfWeek;
  
  public $hourOfDay;

  
  public function setDayOfWeek($dayOfWeek)
  {
    $this->dayOfWeek = $dayOfWeek;
  }
  
  public function getDayOfWeek()
  {
    return $this->dayOfWeek;
  }
  
  public function setHourOfDay($hourOfDay)
  {
    $this->hourOfDay = $hourOfDay;
  }
  
  public function getHourOfDay()
  {
    return $this->hourOfDay;
  }
}


class_alias(MaintenanceWindow::class, 'Google_Service_DataprocMetastore_MaintenanceWindow');
