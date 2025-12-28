<?php


namespace Google\Service\Dataform;

class RemoveDirectoryRequest extends \Google\Model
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


class_alias(RemoveDirectoryRequest::class, 'Google_Service_Dataform_RemoveDirectoryRequest');
