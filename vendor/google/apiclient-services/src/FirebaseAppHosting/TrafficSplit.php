<?php


namespace Google\Service\FirebaseAppHosting;

class TrafficSplit extends \Google\Model
{
  
  public $build;
  
  public $percent;

  
  public function setBuild($build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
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


class_alias(TrafficSplit::class, 'Google_Service_FirebaseAppHosting_TrafficSplit');
