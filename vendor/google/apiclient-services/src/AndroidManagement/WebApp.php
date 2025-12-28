<?php


namespace Google\Service\AndroidManagement;

class WebApp extends \Google\Collection
{
  
  public const DISPLAY_MODE_DISPLAY_MODE_UNSPECIFIED = 'DISPLAY_MODE_UNSPECIFIED';
  
  public const DISPLAY_MODE_MINIMAL_UI = 'MINIMAL_UI';
  
  public const DISPLAY_MODE_STANDALONE = 'STANDALONE';
  
  public const DISPLAY_MODE_FULL_SCREEN = 'FULL_SCREEN';
  protected $collection_key = 'icons';
  
  public $displayMode;
  protected $iconsType = WebAppIcon::class;
  protected $iconsDataType = 'array';
  
  public $name;
  
  public $startUrl;
  
  public $title;
  
  public $versionCode;

  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
}


class_alias(WebApp::class, 'Google_Service_AndroidManagement_WebApp');
