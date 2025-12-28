<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'artifacts';
  protected $artifactsType = GoogleCloudAiplatformV1Artifact::class;
  protected $artifactsDataType = 'array';
  
  public $nextPageToken;

  
  public function setArtifacts($artifacts)
  {
    $this->artifacts = $artifacts;
  }
  
  public function getArtifacts()
  {
    return $this->artifacts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudAiplatformV1ListArtifactsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListArtifactsResponse');
