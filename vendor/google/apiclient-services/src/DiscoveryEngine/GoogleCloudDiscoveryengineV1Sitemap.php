<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Sitemap extends \Google\Model
{
  
  public $createTime;
  
  public $name;
  
  public $uri;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Sitemap::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Sitemap');
