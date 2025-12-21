<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListFeatureViewSyncsResponse extends \Google\Collection
{
  protected $collection_key = 'featureViewSyncs';
  protected $featureViewSyncsType = GoogleCloudAiplatformV1FeatureViewSync::class;
  protected $featureViewSyncsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeatureViewSyncs($featureViewSyncs)
  {
    $this->featureViewSyncs = $featureViewSyncs;
  }
  
  public function getFeatureViewSyncs()
  {
    return $this->featureViewSyncs;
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


class_alias(GoogleCloudAiplatformV1ListFeatureViewSyncsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListFeatureViewSyncsResponse');
