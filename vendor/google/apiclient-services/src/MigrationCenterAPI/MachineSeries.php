<?php


namespace Google\Service\MigrationCenterAPI;

class MachineSeries extends \Google\Model
{
  
  public $code;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(MachineSeries::class, 'Google_Service_MigrationCenterAPI_MachineSeries');
