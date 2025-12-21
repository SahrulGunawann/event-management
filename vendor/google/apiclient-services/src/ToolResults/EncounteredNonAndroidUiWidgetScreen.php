<?php


namespace Google\Service\ToolResults;

class EncounteredNonAndroidUiWidgetScreen extends \Google\Collection
{
  protected $collection_key = 'screenIds';
  
  public $distinctScreens;
  
  public $screenIds;

  
  public function setDistinctScreens($distinctScreens)
  {
    $this->distinctScreens = $distinctScreens;
  }
  
  public function getDistinctScreens()
  {
    return $this->distinctScreens;
  }
  
  public function setScreenIds($screenIds)
  {
    $this->screenIds = $screenIds;
  }
  
  public function getScreenIds()
  {
    return $this->screenIds;
  }
}


class_alias(EncounteredNonAndroidUiWidgetScreen::class, 'Google_Service_ToolResults_EncounteredNonAndroidUiWidgetScreen');
