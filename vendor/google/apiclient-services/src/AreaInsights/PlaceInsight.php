<?php


namespace Google\Service\AreaInsights;

class PlaceInsight extends \Google\Model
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


class_alias(PlaceInsight::class, 'Google_Service_AreaInsights_PlaceInsight');
