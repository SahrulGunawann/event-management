<?php


namespace Google\Service\OSConfig;

class FixedOrPercent extends \Google\Model
{
  
  public $fixed;
  
  public $percent;

  
  public function setFixed($fixed)
  {
    $this->fixed = $fixed;
  }
  
  public function getFixed()
  {
    return $this->fixed;
  }
  
  public function setPercent($percent)
  {
    $this->percent = $percent;
  }
  
  public function getPercent()
  {
    return $this->percent;
  }
}


class_alias(FixedOrPercent::class, 'Google_Service_OSConfig_FixedOrPercent');
