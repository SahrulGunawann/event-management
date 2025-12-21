<?php


namespace Google\Service\Dataproc;

class LoggingConfig extends \Google\Model
{
  
  public $driverLogLevels;

  
  public function setDriverLogLevels($driverLogLevels)
  {
    $this->driverLogLevels = $driverLogLevels;
  }
  
  public function getDriverLogLevels()
  {
    return $this->driverLogLevels;
  }
}


class_alias(LoggingConfig::class, 'Google_Service_Dataproc_LoggingConfig');
