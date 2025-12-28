<?php


namespace Google\Service\ArtifactRegistry;

class UploadFileRequest extends \Google\Model
{
  
  public $fileId;

  
  public function setFileId($fileId)
  {
    $this->fileId = $fileId;
  }
  
  public function getFileId()
  {
    return $this->fileId;
  }
}


class_alias(UploadFileRequest::class, 'Google_Service_ArtifactRegistry_UploadFileRequest');
