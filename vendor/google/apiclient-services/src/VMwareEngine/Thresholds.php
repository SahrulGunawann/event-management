<?php


namespace Google\Service\VMwareEngine;

class Thresholds extends \Google\Model
{
  
  public $scaleIn;
  
  public $scaleOut;

  
  public function setScaleIn($scaleIn)
  {
    $this->scaleIn = $scaleIn;
  }
  
  public function getScaleIn()
  {
    return $this->scaleIn;
  }
  
  public function setScaleOut($scaleOut)
  {
    $this->scaleOut = $scaleOut;
  }
  
  public function getScaleOut()
  {
    return $this->scaleOut;
  }
}


class_alias(Thresholds::class, 'Google_Service_VMwareEngine_Thresholds');
