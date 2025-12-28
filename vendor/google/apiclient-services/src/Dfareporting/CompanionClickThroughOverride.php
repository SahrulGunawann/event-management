<?php


namespace Google\Service\Dfareporting;

class CompanionClickThroughOverride extends \Google\Model
{
  protected $clickThroughUrlType = ClickThroughUrl::class;
  protected $clickThroughUrlDataType = '';
  
  public $creativeId;

  
  public function setClickThroughUrl(ClickThroughUrl $clickThroughUrl)
  {
    $this->clickThroughUrl = $clickThroughUrl;
  }
  
  public function getClickThroughUrl()
  {
    return $this->clickThroughUrl;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
}


class_alias(CompanionClickThroughOverride::class, 'Google_Service_Dfareporting_CompanionClickThroughOverride');
