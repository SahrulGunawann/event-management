<?php


namespace Google\Service\TPU;

class Guaranteed extends \Google\Model
{
  
  public $minDuration;

  
  public function setMinDuration($minDuration)
  {
    $this->minDuration = $minDuration;
  }
  
  public function getMinDuration()
  {
    return $this->minDuration;
  }
}


class_alias(Guaranteed::class, 'Google_Service_TPU_Guaranteed');
