<?php


namespace Google\Service\Compute;

class LogConfigDataAccessOptions extends \Google\Model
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


class_alias(LogConfigDataAccessOptions::class, 'Google_Service_Compute_LogConfigDataAccessOptions');
