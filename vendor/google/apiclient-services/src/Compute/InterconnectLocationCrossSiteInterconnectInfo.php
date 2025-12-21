<?php


namespace Google\Service\Compute;

class InterconnectLocationCrossSiteInterconnectInfo extends \Google\Model
{
  
  public $city;

  
  public function setCity($city)
  {
    $this->city = $city;
  }
  
  public function getCity()
  {
    return $this->city;
  }
}


class_alias(InterconnectLocationCrossSiteInterconnectInfo::class, 'Google_Service_Compute_InterconnectLocationCrossSiteInterconnectInfo');
