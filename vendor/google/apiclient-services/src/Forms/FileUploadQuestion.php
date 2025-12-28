<?php


namespace Google\Service\Forms;

class FileUploadQuestion extends \Google\Collection
{
  protected $collection_key = 'types';
  
  public $folderId;
  
  public $maxFileSize;
  
  public $maxFiles;
  
  public $types;

  
  public function setFolderId($folderId)
  {
    $this->folderId = $folderId;
  }
  
  public function getFolderId()
  {
    return $this->folderId;
  }
  
  public function setMaxFileSize($maxFileSize)
  {
    $this->maxFileSize = $maxFileSize;
  }
  
  public function getMaxFileSize()
  {
    return $this->maxFileSize;
  }
  
  public function setMaxFiles($maxFiles)
  {
    $this->maxFiles = $maxFiles;
  }
  
  public function getMaxFiles()
  {
    return $this->maxFiles;
  }
  
  public function setTypes($types)
  {
    $this->types = $types;
  }
  
  public function getTypes()
  {
    return $this->types;
  }
}


class_alias(FileUploadQuestion::class, 'Google_Service_Forms_FileUploadQuestion');
