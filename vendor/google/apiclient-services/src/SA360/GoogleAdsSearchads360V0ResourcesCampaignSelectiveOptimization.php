<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignSelectiveOptimization extends \Google\Collection
{
  protected $collection_key = 'conversionActions';
  
  public $conversionActions;

  
  public function setConversionActions($conversionActions)
  {
    $this->conversionActions = $conversionActions;
  }
  
  public function getConversionActions()
  {
    return $this->conversionActions;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignSelectiveOptimization::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignSelectiveOptimization');
