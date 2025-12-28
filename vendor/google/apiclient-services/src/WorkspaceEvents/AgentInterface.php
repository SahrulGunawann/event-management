<?php


namespace Google\Service\WorkspaceEvents;

class AgentInterface extends \Google\Model
{
  
  public $transport;
  
  public $url;

  
  public function setTransport($transport)
  {
    $this->transport = $transport;
  }
  
  public function getTransport()
  {
    return $this->transport;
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


class_alias(AgentInterface::class, 'Google_Service_WorkspaceEvents_AgentInterface');
