<?php


namespace Google\Service\Forms;

class FileUploadAnswer extends \Google\Model
{
  
  public $fileId;
  
  public $fileName;
  
  public $mimeType;

  
  public function setFileId($fileId)
  {
    $this->fileId = $fileId;
  }
  
  public function getFileId()
  {
    return $this->fileId;
  }
  
  public function setFileName($fileName)
  {
    $this->fileName = $fileName;
  }
  
  public function getFileName()
  {
    return $this->fileName;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(FileUploadAnswer::class, 'Google_Service_Forms_FileUploadAnswer');
