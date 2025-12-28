<?php


namespace Google\Service\Spanner;

class SingleRegionQuorum extends \Google\Model
{
  
  public $servingLocation;

  
  public function setServingLocation($servingLocation)
  {
    $this->servingLocation = $servingLocation;
  }
  
  public function getServingLocation()
  {
    return $this->servingLocation;
  }
}


class_alias(SingleRegionQuorum::class, 'Google_Service_Spanner_SingleRegionQuorum');
