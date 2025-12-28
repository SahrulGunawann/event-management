<?php


namespace Google\Service\ToolResults;

class ScreenshotCluster extends \Google\Collection
{
  protected $collection_key = 'screens';
  
  public $activity;
  
  public $clusterId;
  protected $keyScreenType = Screen::class;
  protected $keyScreenDataType = '';
  protected $screensType = Screen::class;
  protected $screensDataType = 'array';

  
  public function setActivity($activity)
  {
    $this->activity = $activity;
  }
  
  public function getActivity()
  {
    return $this->activity;
  }
  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setKeyScreen(Screen $keyScreen)
  {
    $this->keyScreen = $keyScreen;
  }
  
  public function getKeyScreen()
  {
    return $this->keyScreen;
  }
  
  public function setScreens($screens)
  {
    $this->screens = $screens;
  }
  
  public function getScreens()
  {
    return $this->screens;
  }
}


class_alias(ScreenshotCluster::class, 'Google_Service_ToolResults_ScreenshotCluster');
