<?php


namespace Google\Service\Dataform;

class RemoveFileRequest extends \Google\Model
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


class_alias(RemoveFileRequest::class, 'Google_Service_Dataform_RemoveFileRequest');
