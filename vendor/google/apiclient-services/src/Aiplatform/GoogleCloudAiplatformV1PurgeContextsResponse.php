<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PurgeContextsResponse extends \Google\Collection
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


class_alias(GoogleCloudAiplatformV1PurgeContextsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PurgeContextsResponse');
