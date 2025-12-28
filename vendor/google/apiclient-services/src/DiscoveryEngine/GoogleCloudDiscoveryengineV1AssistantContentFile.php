<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AssistantContentFile extends \Google\Model
{
  
  public $fileId;
  
  public $mimeType;

  
  public function setFileId($fileId)
  {
    $this->fileId = $fileId;
  }
  
  public function getFileId()
  {
    return $this->fileId;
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


class_alias(GoogleCloudDiscoveryengineV1AssistantContentFile::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AssistantContentFile');
