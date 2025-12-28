<?php


namespace Google\Service\ShoppingContent;

class LiaAboutPageSettings extends \Google\Model
{
  
  public $status;
  
  public $url;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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


class_alias(LiaAboutPageSettings::class, 'Google_Service_ShoppingContent_LiaAboutPageSettings');
