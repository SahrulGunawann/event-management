<?php


namespace Google\Service\RealTimeBidding;

class RemoveTargetedSitesRequest extends \Google\Collection
{
  protected $collection_key = 'sites';
  
  public $sites;

  
  public function setSites($sites)
  {
    $this->sites = $sites;
  }
  
  public function getSites()
  {
    return $this->sites;
  }
}


class_alias(RemoveTargetedSitesRequest::class, 'Google_Service_RealTimeBidding_RemoveTargetedSitesRequest');
