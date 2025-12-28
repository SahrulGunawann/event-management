<?php


namespace Google\Service\Compute;

class RouterBgpPeerCustomLearnedIpRange extends \Google\Model
{
  
  public $range;

  
  public function setRange($range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(RouterBgpPeerCustomLearnedIpRange::class, 'Google_Service_Compute_RouterBgpPeerCustomLearnedIpRange');
