<?php


namespace Google\Service\Dataform;

class MoveDirectoryRequest extends \Google\Model
{
  
  public $newPath;
  
  public $path;

  
  public function setNewPath($newPath)
  {
    $this->newPath = $newPath;
  }
  
  public function getNewPath()
  {
    return $this->newPath;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(MoveDirectoryRequest::class, 'Google_Service_Dataform_MoveDirectoryRequest');
