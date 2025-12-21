<?php


namespace Google\Service\CloudLifeSciences;

class Mount extends \Google\Model
{
  
  public $disk;
  
  public $path;
  
  public $readOnly;

  
  public function setDisk($disk)
  {
    $this->disk = $disk;
  }
  
  public function getDisk()
  {
    return $this->disk;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
}


class_alias(Mount::class, 'Google_Service_CloudLifeSciences_Mount');
