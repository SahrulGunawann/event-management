<?php


namespace Google\Service\ToolResults;

class StartActivityNotFound extends \Google\Model
{
  
  public $action;
  
  public $uri;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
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


class_alias(StartActivityNotFound::class, 'Google_Service_ToolResults_StartActivityNotFound');
