<?php


namespace Google\Service\DiscoveryEngine;

class GoogleApiDistributionBucketOptionsExplicit extends \Google\Collection
{
  protected $collection_key = 'bounds';
  
  public $bounds;

  public function setBounds($bounds)
  {
    $this->bounds = $bounds;
  }
  public function getBounds()
  {
    return $this->bounds;
  }
}


class_alias(GoogleApiDistributionBucketOptionsExplicit::class, 'Google_Service_DiscoveryEngine_GoogleApiDistributionBucketOptionsExplicit');
