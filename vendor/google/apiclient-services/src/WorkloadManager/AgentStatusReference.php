<?php


namespace Google\Service\WorkloadManager;

class AgentStatusReference extends \Google\Model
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


class_alias(AgentStatusReference::class, 'Google_Service_WorkloadManager_AgentStatusReference');
