<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1GcsSource extends \Google\Collection
{
  protected $collection_key = 'uris';
  
  public $uris;

  
  public function setUris($uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
}


class_alias(GoogleCloudAiplatformV1GcsSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1GcsSource');
