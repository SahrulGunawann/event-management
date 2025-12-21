<?php


namespace Google\Service\OSConfig;

class OSPolicyResourceRepositoryResourceGooRepository extends \Google\Model
{
  
  public $name;
  
  public $url;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(OSPolicyResourceRepositoryResourceGooRepository::class, 'Google_Service_OSConfig_OSPolicyResourceRepositoryResourceGooRepository');
