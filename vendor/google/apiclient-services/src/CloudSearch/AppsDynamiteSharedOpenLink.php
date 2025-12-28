<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedOpenLink extends \Google\Model
{
  protected $appUriType = AppsDynamiteSharedOpenLinkAppUri::class;
  protected $appUriDataType = '';
  public $appUri;
  
  public $onClose;
  
  public $openAs;
  
  public $url;

  
  public function setAppUri(AppsDynamiteSharedOpenLinkAppUri $appUri)
  {
    $this->appUri = $appUri;
  }
  
  public function getAppUri()
  {
    return $this->appUri;
  }
  
  public function setOnClose($onClose)
  {
    $this->onClose = $onClose;
  }
  
  public function getOnClose()
  {
    return $this->onClose;
  }
  
  public function setOpenAs($openAs)
  {
    $this->openAs = $openAs;
  }
  
  public function getOpenAs()
  {
    return $this->openAs;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(AppsDynamiteSharedOpenLink::class, 'Google_Service_CloudSearch_AppsDynamiteSharedOpenLink');
