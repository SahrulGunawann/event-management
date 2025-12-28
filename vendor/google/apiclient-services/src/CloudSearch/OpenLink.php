<?php


namespace Google\Service\CloudSearch;

class OpenLink extends \Google\Model
{
  
  public $loadIndicator;
  
  public $onClose;
  
  public $openAs;
  
  public $url;

  
  public function setLoadIndicator($loadIndicator)
  {
    $this->loadIndicator = $loadIndicator;
  }
  
  public function getLoadIndicator()
  {
    return $this->loadIndicator;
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


class_alias(OpenLink::class, 'Google_Service_CloudSearch_OpenLink');
