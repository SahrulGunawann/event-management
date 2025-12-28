<?php


namespace Google\Service\DisplayVideo;

class Site extends \Google\Model
{
  
  public $name;
  
  public $urlOrAppId;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUrlOrAppId($urlOrAppId)
  {
    $this->urlOrAppId = $urlOrAppId;
  }
  
  public function getUrlOrAppId()
  {
    return $this->urlOrAppId;
  }
}


class_alias(Site::class, 'Google_Service_DisplayVideo_Site');
