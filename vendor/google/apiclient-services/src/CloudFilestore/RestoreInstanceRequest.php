<?php


namespace Google\Service\CloudFilestore;

class RestoreInstanceRequest extends \Google\Model
{
  
  public $fileShare;
  
  public $sourceBackup;

  
  public function setFileShare($fileShare)
  {
    $this->fileShare = $fileShare;
  }
  
  public function getFileShare()
  {
    return $this->fileShare;
  }
  
  public function setSourceBackup($sourceBackup)
  {
    $this->sourceBackup = $sourceBackup;
  }
  
  public function getSourceBackup()
  {
    return $this->sourceBackup;
  }
}


class_alias(RestoreInstanceRequest::class, 'Google_Service_CloudFilestore_RestoreInstanceRequest');
