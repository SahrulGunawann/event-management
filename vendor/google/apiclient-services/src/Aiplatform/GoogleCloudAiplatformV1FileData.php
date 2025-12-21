<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FileData extends \Google\Model
{
  
  public $displayName;
  
  public $fileUri;
  
  public $mimeType;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFileUri($fileUri)
  {
    $this->fileUri = $fileUri;
  }
  
  public function getFileUri()
  {
    return $this->fileUri;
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


class_alias(GoogleCloudAiplatformV1FileData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FileData');
