<?php


namespace Google\Service\ToolResults;

class FileReference extends \Google\Model
{
  
  public $fileUri;

  
  public function setFileUri($fileUri)
  {
    $this->fileUri = $fileUri;
  }
  
  public function getFileUri()
  {
    return $this->fileUri;
  }
}


class_alias(FileReference::class, 'Google_Service_ToolResults_FileReference');
