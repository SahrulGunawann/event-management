<?php


namespace Google\Service\Dfareporting;

class YoutubeSettings extends \Google\Collection
{
  protected $collection_key = 'longHeadlines';
  
  public $businessLogoCreativeIds;
  
  public $businessName;
  
  public $callToActions;
  
  public $descriptions;
  
  public $headlines;
  
  public $longHeadlines;

  
  public function setBusinessLogoCreativeIds($businessLogoCreativeIds)
  {
    $this->businessLogoCreativeIds = $businessLogoCreativeIds;
  }
  
  public function getBusinessLogoCreativeIds()
  {
    return $this->businessLogoCreativeIds;
  }
  
  public function setBusinessName($businessName)
  {
    $this->businessName = $businessName;
  }
  
  public function getBusinessName()
  {
    return $this->businessName;
  }
  
  public function setCallToActions($callToActions)
  {
    $this->callToActions = $callToActions;
  }
  
  public function getCallToActions()
  {
    return $this->callToActions;
  }
  
  public function setDescriptions($descriptions)
  {
    $this->descriptions = $descriptions;
  }
  
  public function getDescriptions()
  {
    return $this->descriptions;
  }
  
  public function setHeadlines($headlines)
  {
    $this->headlines = $headlines;
  }
  
  public function getHeadlines()
  {
    return $this->headlines;
  }
  
  public function setLongHeadlines($longHeadlines)
  {
    $this->longHeadlines = $longHeadlines;
  }
  
  public function getLongHeadlines()
  {
    return $this->longHeadlines;
  }
}


class_alias(YoutubeSettings::class, 'Google_Service_Dfareporting_YoutubeSettings');
