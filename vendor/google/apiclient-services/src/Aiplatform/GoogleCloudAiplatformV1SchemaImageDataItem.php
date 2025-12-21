<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaImageDataItem extends \Google\Model
{
  
  public $gcsUri;
  
  public $mimeType;

  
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


class_alias(GoogleCloudAiplatformV1SchemaImageDataItem::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaImageDataItem');
