<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ImageConfigImageOutputOptions extends \Google\Model
{
  
  public $compressionQuality;
  
  public $mimeType;

  
  public function setCompressionQuality($compressionQuality)
  {
    $this->compressionQuality = $compressionQuality;
  }
  
  public function getCompressionQuality()
  {
    return $this->compressionQuality;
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


class_alias(GoogleCloudAiplatformV1ImageConfigImageOutputOptions::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ImageConfigImageOutputOptions');
