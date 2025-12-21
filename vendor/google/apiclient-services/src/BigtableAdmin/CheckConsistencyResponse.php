<?php


namespace Google\Service\BigtableAdmin;

class CheckConsistencyResponse extends \Google\Model
{
  
  public $consistent;

  
  public function setConsistent($consistent)
  {
    $this->consistent = $consistent;
  }
  
  public function getConsistent()
  {
    return $this->consistent;
  }
}


class_alias(CheckConsistencyResponse::class, 'Google_Service_BigtableAdmin_CheckConsistencyResponse');
