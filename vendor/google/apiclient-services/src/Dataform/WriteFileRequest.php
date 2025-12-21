<?php


namespace Google\Service\Dataform;

class WriteFileRequest extends \Google\Model
{
  
  public $contents;
  
  public $path;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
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


class_alias(WriteFileRequest::class, 'Google_Service_Dataform_WriteFileRequest');
