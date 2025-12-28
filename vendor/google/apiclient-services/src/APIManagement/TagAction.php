<?php


namespace Google\Service\APIManagement;

class TagAction extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ADD = 'ADD';
  
  public const ACTION_REMOVE = 'REMOVE';
  
  public $action;
  
  public $tag;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(TagAction::class, 'Google_Service_APIManagement_TagAction');
