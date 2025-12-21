<?php


namespace Google\Service\RealTimeBidding;

class AddTargetedSitesRequest extends \Google\Collection
{
  
  public const TARGETING_MODE_TARGETING_MODE_UNSPECIFIED = 'TARGETING_MODE_UNSPECIFIED';
  
  public const TARGETING_MODE_INCLUSIVE = 'INCLUSIVE';
  
  public const TARGETING_MODE_EXCLUSIVE = 'EXCLUSIVE';
  protected $collection_key = 'sites';
  
  public $sites;
  
  public $targetingMode;

  
  public function setSites($sites)
  {
    $this->sites = $sites;
  }
  
  public function getSites()
  {
    return $this->sites;
  }
  
  public function setTargetingMode($targetingMode)
  {
    $this->targetingMode = $targetingMode;
  }
  
  public function getTargetingMode()
  {
    return $this->targetingMode;
  }
}


class_alias(AddTargetedSitesRequest::class, 'Google_Service_RealTimeBidding_AddTargetedSitesRequest');
