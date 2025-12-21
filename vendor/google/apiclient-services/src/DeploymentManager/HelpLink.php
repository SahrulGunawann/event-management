<?php


namespace Google\Service\DeploymentManager;

class HelpLink extends \Google\Model
{
  
  public $description;
  
  public $url;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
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


class_alias(HelpLink::class, 'Google_Service_DeploymentManager_HelpLink');
