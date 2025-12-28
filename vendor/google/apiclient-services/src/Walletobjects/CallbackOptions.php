<?php


namespace Google\Service\Walletobjects;

class CallbackOptions extends \Google\Model
{
  
  public $updateRequestUrl;
  
  public $url;

  
  public function setUpdateRequestUrl($updateRequestUrl)
  {
    $this->updateRequestUrl = $updateRequestUrl;
  }
  
  public function getUpdateRequestUrl()
  {
    return $this->updateRequestUrl;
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


class_alias(CallbackOptions::class, 'Google_Service_Walletobjects_CallbackOptions');
