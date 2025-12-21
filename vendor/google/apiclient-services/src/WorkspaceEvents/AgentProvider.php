<?php


namespace Google\Service\WorkspaceEvents;

class AgentProvider extends \Google\Model
{
  
  public $organization;
  
  public $url;

  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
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


class_alias(AgentProvider::class, 'Google_Service_WorkspaceEvents_AgentProvider');
