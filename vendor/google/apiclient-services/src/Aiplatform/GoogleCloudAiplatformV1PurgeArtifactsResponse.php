<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PurgeArtifactsResponse extends \Google\Collection
{
  protected $collection_key = 'purgeSample';
  
  public $purgeCount;
  
  public $purgeSample;

  
  public function setPurgeCount($purgeCount)
  {
    $this->purgeCount = $purgeCount;
  }
  
  public function getPurgeCount()
  {
    return $this->purgeCount;
  }
  
  public function setPurgeSample($purgeSample)
  {
    $this->purgeSample = $purgeSample;
  }
  
  public function getPurgeSample()
  {
    return $this->purgeSample;
  }
}


class_alias(GoogleCloudAiplatformV1PurgeArtifactsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PurgeArtifactsResponse');
