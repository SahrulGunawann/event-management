<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedActivityFeedAnnotationDataUserInfo extends \Google\Model
{
  
  public $updaterCountDisplayType;
  
  public $updaterCountToShow;
  protected $updaterToShowType = UserId::class;
  protected $updaterToShowDataType = '';

  
  public function setUpdaterCountDisplayType($updaterCountDisplayType)
  {
    $this->updaterCountDisplayType = $updaterCountDisplayType;
  }
  
  public function getUpdaterCountDisplayType()
  {
    return $this->updaterCountDisplayType;
  }
  
  public function setUpdaterCountToShow($updaterCountToShow)
  {
    $this->updaterCountToShow = $updaterCountToShow;
  }
  
  public function getUpdaterCountToShow()
  {
    return $this->updaterCountToShow;
  }
  
  public function setUpdaterToShow(UserId $updaterToShow)
  {
    $this->updaterToShow = $updaterToShow;
  }
  
  public function getUpdaterToShow()
  {
    return $this->updaterToShow;
  }
}


class_alias(AppsDynamiteSharedActivityFeedAnnotationDataUserInfo::class, 'Google_Service_CloudSearch_AppsDynamiteSharedActivityFeedAnnotationDataUserInfo');
