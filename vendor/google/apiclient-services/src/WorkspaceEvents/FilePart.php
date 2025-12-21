<?php


namespace Google\Service\WorkspaceEvents;

class FilePart extends \Google\Model
{
  
  public $fileWithBytes;
  
  public $fileWithUri;
  
  public $mimeType;
  
  public $name;

  
  public function setFileWithBytes($fileWithBytes)
  {
    $this->fileWithBytes = $fileWithBytes;
  }
  
  public function getFileWithBytes()
  {
    return $this->fileWithBytes;
  }
  
  public function setFileWithUri($fileWithUri)
  {
    $this->fileWithUri = $fileWithUri;
  }
  
  public function getFileWithUri()
  {
    return $this->fileWithUri;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(FilePart::class, 'Google_Service_WorkspaceEvents_FilePart');
