<?php


namespace Google\Service\AdExchangeBuyerII;

class UrlTargeting extends \Google\Collection
{
  protected $collection_key = 'targetedUrls';
  
  public $excludedUrls;
  
  public $targetedUrls;

  
  public function setExcludedUrls($excludedUrls)
  {
    $this->excludedUrls = $excludedUrls;
  }
  
  public function getExcludedUrls()
  {
    return $this->excludedUrls;
  }
  
  public function setTargetedUrls($targetedUrls)
  {
    $this->targetedUrls = $targetedUrls;
  }
  
  public function getTargetedUrls()
  {
    return $this->targetedUrls;
  }
}


class_alias(UrlTargeting::class, 'Google_Service_AdExchangeBuyerII_UrlTargeting');
