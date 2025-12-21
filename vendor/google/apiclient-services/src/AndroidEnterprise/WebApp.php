<?php


namespace Google\Service\AndroidEnterprise;

class WebApp extends \Google\Collection
{
  public const DISPLAY_MODE_displayModeUnspecified = 'displayModeUnspecified';
  
  public const DISPLAY_MODE_minimalUi = 'minimalUi';
  
  public const DISPLAY_MODE_standalone = 'standalone';
  
  public const DISPLAY_MODE_fullScreen = 'fullScreen';
  protected $collection_key = 'icons';
  
  public $displayMode;
  protected $iconsType = WebAppIcon::class;
  protected $iconsDataType = 'array';
  
  public $isPublished;
  
  public $startUrl;
  
  public $title;
  
  public $versionCode;
  
  public $webAppId;

  
  public function setDisplayMode($displayMode)
  {
    $this->displayMode = $displayMode;
  }
  
  public function getDisplayMode()
  {
    return $this->displayMode;
  }
  
  public function setIcons($icons)
  {
    $this->icons = $icons;
  }
  
  public function getIcons()
  {
    return $this->icons;
  }
  
  public function setIsPublished($isPublished)
  {
    $this->isPublished = $isPublished;
  }
  
  public function getIsPublished()
  {
    return $this->isPublished;
  }
  
  public function setStartUrl($startUrl)
  {
    $this->startUrl = $startUrl;
  }
  
  public function getStartUrl()
  {
    return $this->startUrl;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
  
  public function setWebAppId($webAppId)
  {
    $this->webAppId = $webAppId;
  }
  
  public function getWebAppId()
  {
    return $this->webAppId;
  }
}


class_alias(WebApp::class, 'Google_Service_AndroidEnterprise_WebApp');
