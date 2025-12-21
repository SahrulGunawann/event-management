<?php


namespace Google\Service\AreaInsights;

class Region extends \Google\Model
{
  
  public $place;

  
  public function setPlace($place)
  {
    $this->place = $place;
  }
  
  public function getPlace()
  {
    return $this->place;
  }
}


class_alias(Region::class, 'Google_Service_AreaInsights_Region');
