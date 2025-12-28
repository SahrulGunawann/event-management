<?php


namespace Google\Service\SecureSourceManager;

class HostConfig extends \Google\Model
{
  
  public $api;
  
  public $gitHttp;
  
  public $gitSsh;
  
  public $html;

  
  public function setApi($api)
  {
    $this->api = $api;
  }
  
  public function getApi()
  {
    return $this->api;
  }
  
  public function setGitHttp($gitHttp)
  {
    $this->gitHttp = $gitHttp;
  }
  
  public function getGitHttp()
  {
    return $this->gitHttp;
  }
  
  public function setGitSsh($gitSsh)
  {
    $this->gitSsh = $gitSsh;
  }
  
  public function getGitSsh()
  {
    return $this->gitSsh;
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


class_alias(HostConfig::class, 'Google_Service_SecureSourceManager_HostConfig');
