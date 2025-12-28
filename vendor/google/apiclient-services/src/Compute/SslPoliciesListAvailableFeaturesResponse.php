<?php


namespace Google\Service\Compute;

class SslPoliciesListAvailableFeaturesResponse extends \Google\Collection
{
  protected $collection_key = 'features';
  
  public $features;

  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
}


class_alias(SslPoliciesListAvailableFeaturesResponse::class, 'Google_Service_Compute_SslPoliciesListAvailableFeaturesResponse');
