<?php


namespace Google\Service\Dataform;

class UncommittedFileChange extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ADDED = 'ADDED';
  
  public const STATE_DELETED = 'DELETED';
  
  public const STATE_MODIFIED = 'MODIFIED';
  
  public const STATE_HAS_CONFLICTS = 'HAS_CONFLICTS';
  
  public $path;
  
  public $state;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(UncommittedFileChange::class, 'Google_Service_Dataform_UncommittedFileChange');
