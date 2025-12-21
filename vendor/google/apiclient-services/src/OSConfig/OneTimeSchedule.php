<?php


namespace Google\Service\OSConfig;

class OneTimeSchedule extends \Google\Model
{
  
  public $executeTime;

  
  public function setExecuteTime($executeTime)
  {
    $this->executeTime = $executeTime;
  }
  
  public function getExecuteTime()
  {
    return $this->executeTime;
  }
}


class_alias(OneTimeSchedule::class, 'Google_Service_OSConfig_OneTimeSchedule');
