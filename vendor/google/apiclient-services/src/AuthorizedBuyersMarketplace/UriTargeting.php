<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class UriTargeting extends \Google\Collection
{
  protected $collection_key = 'targetedUris';
  
  public $excludedUris;
  
  public $targetedUris;

  
  public function setExcludedUris($excludedUris)
  {
    $this->excludedUris = $excludedUris;
  }
  
  public function getExcludedUris()
  {
    return $this->excludedUris;
  }
  
  public function setTargetedUris($targetedUris)
  {
    $this->targetedUris = $targetedUris;
  }
  
  public function getTargetedUris()
  {
    return $this->targetedUris;
  }
}


class_alias(UriTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_UriTargeting');
