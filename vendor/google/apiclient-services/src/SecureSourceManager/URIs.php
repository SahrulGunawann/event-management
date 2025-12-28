<?php


namespace Google\Service\SecureSourceManager;

class URIs extends \Google\Model
{
  
  public $api;
  
  public $gitHttps;
  
  public $html;

  
  public function setApi($api)
  {
    $this->api = $api;
  }
  
  public function getApi()
  {
    return $this->api;
  }
  
  public function setGitHttps($gitHttps)
  {
    $this->gitHttps = $gitHttps;
  }
  
  public function getGitHttps()
  {
    return $this->gitHttps;
  }
  
  public function setHtml($html)
  {
    $this->html = $html;
  }
  
  public function getHtml()
  {
    return $this->html;
  }
}


class_alias(URIs::class, 'Google_Service_SecureSourceManager_URIs');
