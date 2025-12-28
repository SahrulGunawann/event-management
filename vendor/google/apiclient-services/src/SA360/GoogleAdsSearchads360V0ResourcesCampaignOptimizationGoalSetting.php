<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignOptimizationGoalSetting extends \Google\Collection
{
  protected $collection_key = 'optimizationGoalTypes';
  
  public $optimizationGoalTypes;

  
  public function setOptimizationGoalTypes($optimizationGoalTypes)
  {
    $this->optimizationGoalTypes = $optimizationGoalTypes;
  }
  
  public function getOptimizationGoalTypes()
  {
    return $this->optimizationGoalTypes;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignOptimizationGoalSetting::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignOptimizationGoalSetting');
