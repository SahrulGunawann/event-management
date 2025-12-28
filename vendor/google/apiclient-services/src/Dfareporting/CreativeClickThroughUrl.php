<?php


namespace Google\Service\Dfareporting;

class CreativeClickThroughUrl extends \Google\Model
{
  
  public $computedClickThroughUrl;
  
  public $customClickThroughUrl;
  
  public $landingPageId;

  
  public function setComputedClickThroughUrl($computedClickThroughUrl)
  {
    $this->computedClickThroughUrl = $computedClickThroughUrl;
  }
  
  public function getComputedClickThroughUrl()
  {
    return $this->computedClickThroughUrl;
  }
  
  public function setCustomClickThroughUrl($customClickThroughUrl)
  {
    $this->customClickThroughUrl = $customClickThroughUrl;
  }
  
  public function getCustomClickThroughUrl()
  {
    return $this->customClickThroughUrl;
  }
  
  public function setLandingPageId($landingPageId)
  {
    $this->landingPageId = $landingPageId;
  }
  
  public function getLandingPageId()
  {
    return $this->landingPageId;
  }
}


class_alias(CreativeClickThroughUrl::class, 'Google_Service_Dfareporting_CreativeClickThroughUrl');
