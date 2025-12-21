<?php


namespace Google\Service\AnalyticsReporting;

class Activity extends \Google\Collection
{
  protected $collection_key = 'customDimension';
  
  public $activityTime;
  
  public $activityType;
  protected $appviewType = ScreenviewData::class;
  protected $appviewDataType = '';
  
  public $campaign;
  
  public $channelGrouping;
  protected $customDimensionType = CustomDimension::class;
  protected $customDimensionDataType = 'array';
  protected $ecommerceType = EcommerceData::class;
  protected $ecommerceDataType = '';
  protected $eventType = EventData::class;
  protected $eventDataType = '';
  protected $goalsType = GoalSetData::class;
  protected $goalsDataType = '';
  
  public $hostname;
  
  public $keyword;
  
  public $landingPagePath;
  
  public $medium;
  protected $pageviewType = PageviewData::class;
  protected $pageviewDataType = '';
  
  public $source;

  
  public function setActivityTime($activityTime)
  {
    $this->activityTime = $activityTime;
  }
  
  public function getActivityTime()
  {
    return $this->activityTime;
  }
  
  public function setActivityType($activityType)
  {
    $this->activityType = $activityType;
  }
  
  public function getActivityType()
  {
    return $this->activityType;
  }
  
  public function setAppview(ScreenviewData $appview)
  {
    $this->appview = $appview;
  }
  
  public function getAppview()
  {
    return $this->appview;
  }
  
  public function setCampaign($campaign)
  {
    $this->campaign = $campaign;
  }
  
  public function getCampaign()
  {
    return $this->campaign;
  }
  
  public function setChannelGrouping($channelGrouping)
  {
    $this->channelGrouping = $channelGrouping;
  }
  
  public function getChannelGrouping()
  {
    return $this->channelGrouping;
  }
  
  public function setCustomDimension($customDimension)
  {
    $this->customDimension = $customDimension;
  }
  
  public function getCustomDimension()
  {
    return $this->customDimension;
  }
  
  public function setEcommerce(EcommerceData $ecommerce)
  {
    $this->ecommerce = $ecommerce;
  }
  
  public function getEcommerce()
  {
    return $this->ecommerce;
  }
  
  public function setEvent(EventData $event)
  {
    $this->event = $event;
  }
  
  public function getEvent()
  {
    return $this->event;
  }
  
  public function setGoals(GoalSetData $goals)
  {
    $this->goals = $goals;
  }
  
  public function getGoals()
  {
    return $this->goals;
  }
  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
  }
  
  public function setKeyword($keyword)
  {
    $this->keyword = $keyword;
  }
  
  public function getKeyword()
  {
    return $this->keyword;
  }
  
  public function setLandingPagePath($landingPagePath)
  {
    $this->landingPagePath = $landingPagePath;
  }
  
  public function getLandingPagePath()
  {
    return $this->landingPagePath;
  }
  
  public function setMedium($medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
  
  public function setPageview(PageviewData $pageview)
  {
    $this->pageview = $pageview;
  }
  
  public function getPageview()
  {
    return $this->pageview;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(Activity::class, 'Google_Service_AnalyticsReporting_Activity');
