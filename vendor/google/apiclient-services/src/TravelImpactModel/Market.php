<?php


namespace Google\Service\TravelImpactModel;

class Market extends \Google\Model
{
  
  public $destination;
  
  public $origin;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
}


class_alias(Market::class, 'Google_Service_TravelImpactModel_Market');
