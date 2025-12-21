<?php


namespace Google\Service\Dataform;

class DirectoryEntry extends \Google\Model
{
  
  public $directory;
  
  public $file;

  
  public function setDirectory($directory)
  {
    $this->directory = $directory;
  }
  
  public function getDirectory()
  {
    return $this->directory;
  }
  
  public function setFile($file)
  {
    $this->file = $file;
  }
  
  public function getFile()
  {
    return $this->file;
  }
}


class_alias(DirectoryEntry::class, 'Google_Service_Dataform_DirectoryEntry');
