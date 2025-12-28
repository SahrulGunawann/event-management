<?php


namespace Google\Service\Dfareporting;

class SiteSettings extends \Google\Model
{
  
  public const VPAID_ADAPTER_CHOICE_TEMPLATE_DEFAULT = 'DEFAULT';
  public const VPAID_ADAPTER_CHOICE_TEMPLATE_FLASH = 'FLASH';
  public const VPAID_ADAPTER_CHOICE_TEMPLATE_HTML5 = 'HTML5';
  public const VPAID_ADAPTER_CHOICE_TEMPLATE_BOTH = 'BOTH';
  
  public $activeViewOptOut;
  
  public $adBlockingOptOut;
  
  public $disableNewCookie;
  protected $tagSettingType = TagSetting::class;
  protected $tagSettingDataType = '';
  
  public $videoActiveViewOptOutTemplate;
  
  public $vpaidAdapterChoiceTemplate;

  
  public function setActiveViewOptOut($activeViewOptOut)
  {
    $this->activeViewOptOut = $activeViewOptOut;
  }
  
  public function getActiveViewOptOut()
  {
    return $this->activeViewOptOut;
  }
  
  public function setAdBlockingOptOut($adBlockingOptOut)
  {
    $this->adBlockingOptOut = $adBlockingOptOut;
  }
  
  public function getAdBlockingOptOut()
  {
    return $this->adBlockingOptOut;
  }
  
  public function setDisableNewCookie($disableNewCookie)
  {
    $this->disableNewCookie = $disableNewCookie;
  }
  
  public function getDisableNewCookie()
  {
    return $this->disableNewCookie;
  }
  
  public function setTagSetting(TagSetting $tagSetting)
  {
    $this->tagSetting = $tagSetting;
  }
  
  public function getTagSetting()
  {
    return $this->tagSetting;
  }
  
  public function setVideoActiveViewOptOutTemplate($videoActiveViewOptOutTemplate)
  {
    $this->videoActiveViewOptOutTemplate = $videoActiveViewOptOutTemplate;
  }
  
  public function getVideoActiveViewOptOutTemplate()
  {
    return $this->videoActiveViewOptOutTemplate;
  }
  
  public function setVpaidAdapterChoiceTemplate($vpaidAdapterChoiceTemplate)
  {
    $this->vpaidAdapterChoiceTemplate = $vpaidAdapterChoiceTemplate;
  }
  
  public function getVpaidAdapterChoiceTemplate()
  {
    return $this->vpaidAdapterChoiceTemplate;
  }
}


class_alias(SiteSettings::class, 'Google_Service_Dfareporting_SiteSettings');
