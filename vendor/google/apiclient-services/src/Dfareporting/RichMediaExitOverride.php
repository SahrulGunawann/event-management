<?php


namespace Google\Service\Dfareporting;

class RichMediaExitOverride extends \Google\Model
{
  protected $clickThroughUrlType = ClickThroughUrl::class;
  protected $clickThroughUrlDataType = '';
  
  public $enabled;
  
  public $exitId;

  
  public function setClickThroughUrl(ClickThroughUrl $clickThroughUrl)
  {
    $this->clickThroughUrl = $clickThroughUrl;
  }
  
  public function getClickThroughUrl()
  {
    return $this->clickThroughUrl;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setExitId($exitId)
  {
    $this->exitId = $exitId;
  }
  
  public function getExitId()
  {
    return $this->exitId;
  }
}


class_alias(RichMediaExitOverride::class, 'Google_Service_Dfareporting_RichMediaExitOverride');
