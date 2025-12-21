<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageOpenLink extends \Google\Model
{
  protected $appUriType = AppsDynamiteStorageOpenLinkAppUri::class;
  protected $appUriDataType = '';
  
  public $onClose;
  
  public $openAs;
  
  public $url;

  
  public function setAppUri(AppsDynamiteStorageOpenLinkAppUri $appUri)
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


class_alias(AppsDynamiteStorageOpenLink::class, 'Google_Service_CloudSearch_AppsDynamiteStorageOpenLink');
