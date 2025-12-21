<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GenerateVideoResponseVideo extends \Google\Model
{
  
  public $bytesBase64Encoded;
  
  public $gcsUri;
  
  public $mimeType;

  
  public function setBytesBase64Encoded($bytesBase64Encoded)
  {
    $this->bytesBase64Encoded = $bytesBase64Encoded;
  }
  
  public function getBytesBase64Encoded()
  {
    return $this->bytesBase64Encoded;
  }
  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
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


class_alias(GoogleCloudAiplatformV1GenerateVideoResponseVideo::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GenerateVideoResponseVideo');
