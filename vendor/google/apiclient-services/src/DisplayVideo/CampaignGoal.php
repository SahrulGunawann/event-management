<?php


namespace Google\Service\DisplayVideo;

class CampaignGoal extends \Google\Model
{
  
  public const CAMPAIGN_GOAL_TYPE_CAMPAIGN_GOAL_TYPE_UNSPECIFIED = 'CAMPAIGN_GOAL_TYPE_UNSPECIFIED';
  
  public const CAMPAIGN_GOAL_TYPE_CAMPAIGN_GOAL_TYPE_APP_INSTALL = 'CAMPAIGN_GOAL_TYPE_APP_INSTALL';
  
  public const CAMPAIGN_GOAL_TYPE_CAMPAIGN_GOAL_TYPE_BRAND_AWARENESS = 'CAMPAIGN_GOAL_TYPE_BRAND_AWARENESS';
  
  public const CAMPAIGN_GOAL_TYPE_CAMPAIGN_GOAL_TYPE_OFFLINE_ACTION = 'CAMPAIGN_GOAL_TYPE_OFFLINE_ACTION';
  
  public const CAMPAIGN_GOAL_TYPE_CAMPAIGN_GOAL_TYPE_ONLINE_ACTION = 'CAMPAIGN_GOAL_TYPE_ONLINE_ACTION';
  
  public $campaignGoalType;
  protected $performanceGoalType = PerformanceGoal::class;
  protected $performanceGoalDataType = '';

  
  public function setCampaignGoalType($campaignGoalType)
  {
    $this->campaignGoalType = $campaignGoalType;
  }
  
  public function getCampaignGoalType()
  {
    return $this->campaignGoalType;
  }
  
  public function setPerformanceGoal(PerformanceGoal $performanceGoal)
  {
    $this->performanceGoal = $performanceGoal;
  }
  
  public function getPerformanceGoal()
  {
    return $this->performanceGoal;
  }
}


class_alias(CampaignGoal::class, 'Google_Service_DisplayVideo_CampaignGoal');
