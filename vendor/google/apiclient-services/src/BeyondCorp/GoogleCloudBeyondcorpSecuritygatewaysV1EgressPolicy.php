<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1EgressPolicy extends \Google\Collection
{
  protected $collection_key = 'regions';
  
  public $regions;

  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1EgressPolicy::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1EgressPolicy');
