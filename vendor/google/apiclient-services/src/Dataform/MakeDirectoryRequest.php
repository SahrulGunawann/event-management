<?php


namespace Google\Service\Dataform;

class MakeDirectoryRequest extends \Google\Model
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


class_alias(MakeDirectoryRequest::class, 'Google_Service_Dataform_MakeDirectoryRequest');
