<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UrlContextMetadata extends \Google\Collection
{
  protected $collection_key = 'urlMetadata';
  protected $urlMetadataType = GoogleCloudAiplatformV1UrlMetadata::class;
  protected $urlMetadataDataType = 'array';

  
  public function setUrlMetadata($urlMetadata)
  {
    $this->urlMetadata = $urlMetadata;
  }
  
  public function getUrlMetadata()
  {
    return $this->urlMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1UrlContextMetadata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UrlContextMetadata');
