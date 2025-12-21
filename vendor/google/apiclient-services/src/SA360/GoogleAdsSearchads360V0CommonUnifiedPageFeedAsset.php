<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonUnifiedPageFeedAsset extends \Google\Collection
{
  protected $collection_key = 'labels';
  
  public $labels;
  
  public $pageUrl;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPageUrl($pageUrl)
  {
    $this->pageUrl = $pageUrl;
  }
  
  public function getPageUrl()
  {
    return $this->pageUrl;
  }
}


class_alias(GoogleAdsSearchads360V0CommonUnifiedPageFeedAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonUnifiedPageFeedAsset');
