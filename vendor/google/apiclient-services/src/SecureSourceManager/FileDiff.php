<?php


namespace Google\Service\SecureSourceManager;

class FileDiff extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_ADDED = 'ADDED';
  
  public const ACTION_MODIFIED = 'MODIFIED';
  
  public const ACTION_DELETED = 'DELETED';
  
  public $action;
  
  public $name;
  
  public $patch;
  
  public $sha;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPatch($patch)
  {
    $this->patch = $patch;
  }
  
  public function getPatch()
  {
    return $this->patch;
  }
  
  public function setSha($sha)
  {
    $this->sha = $sha;
  }
  
  public function getSha()
  {
    return $this->sha;
  }
}


class_alias(FileDiff::class, 'Google_Service_SecureSourceManager_FileDiff');
