<?php


namespace Google\Service\Compute;

class RouterAdvertisedIpRange extends \Google\Model
{
  
  public $description;
  
  public $range;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setRange($range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(RouterAdvertisedIpRange::class, 'Google_Service_Compute_RouterAdvertisedIpRange');
