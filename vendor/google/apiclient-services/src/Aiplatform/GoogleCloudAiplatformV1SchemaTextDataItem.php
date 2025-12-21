<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTextDataItem extends \Google\Model
{
  
  public $gcsUri;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTextDataItem::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTextDataItem');
