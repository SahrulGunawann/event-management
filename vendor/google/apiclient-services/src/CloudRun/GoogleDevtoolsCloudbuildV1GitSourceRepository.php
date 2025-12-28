<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1GitSourceRepository extends \Google\Model
{
  
  public $developerConnect;
  
  public $url;

  
  public function setDeveloperConnect($developerConnect)
  {
    $this->developerConnect = $developerConnect;
  }
  
  public function getDeveloperConnect()
  {
    return $this->developerConnect;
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


class_alias(GoogleDevtoolsCloudbuildV1GitSourceRepository::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1GitSourceRepository');
