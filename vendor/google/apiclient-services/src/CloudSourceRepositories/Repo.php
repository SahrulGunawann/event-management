<?php


namespace Google\Service\CloudSourceRepositories;

class Repo extends \Google\Model
{
  protected $mirrorConfigType = MirrorConfig::class;
  protected $mirrorConfigDataType = '';
  
  public $name;
  protected $pubsubConfigsType = PubsubConfig::class;
  protected $pubsubConfigsDataType = 'map';
  
  public $size;
  
  public $url;

  
  public function setMirrorConfig(MirrorConfig $mirrorConfig)
  {
    $this->mirrorConfig = $mirrorConfig;
  }
  
  public function getMirrorConfig()
  {
    return $this->mirrorConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPubsubConfigs($pubsubConfigs)
  {
    $this->pubsubConfigs = $pubsubConfigs;
  }
  
  public function getPubsubConfigs()
  {
    return $this->pubsubConfigs;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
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


class_alias(Repo::class, 'Google_Service_CloudSourceRepositories_Repo');
