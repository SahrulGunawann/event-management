<?php


namespace Google\Service\Fitness;

class MapValue extends \Google\Model
{
  
  public $fpVal;

  public function setFpVal($fpVal)
  {
    $this->fpVal = $fpVal;
  }
  public function getFpVal()
  {
    return $this->fpVal;
  }
}


class_alias(MapValue::class, 'Google_Service_Fitness_MapValue');
