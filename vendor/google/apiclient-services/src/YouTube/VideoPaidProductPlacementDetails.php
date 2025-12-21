<?php


namespace Google\Service\YouTube;

class VideoPaidProductPlacementDetails extends \Google\Model
{
  
  public $hasPaidProductPlacement;

  
  public function setHasPaidProductPlacement($hasPaidProductPlacement)
  {
    $this->hasPaidProductPlacement = $hasPaidProductPlacement;
  }
  
  public function getHasPaidProductPlacement()
  {
    return $this->hasPaidProductPlacement;
  }
}


class_alias(VideoPaidProductPlacementDetails::class, 'Google_Service_YouTube_VideoPaidProductPlacementDetails');
