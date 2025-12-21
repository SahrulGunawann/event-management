<?php


namespace Google\Service\GameServices;

class DataAccessOptions extends \Google\Model
{
  
  public $logMode;

  
  public function setLogMode($logMode)
  {
    $this->logMode = $logMode;
  }
  
  public function getLogMode()
  {
    return $this->logMode;
  }
}


class_alias(DataAccessOptions::class, 'Google_Service_GameServices_DataAccessOptions');
