<?php


namespace Google\Service\CloudTasks;

class PathOverride extends \Google\Model
{
  
  public $path;

  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(PathOverride::class, 'Google_Service_CloudTasks_PathOverride');
