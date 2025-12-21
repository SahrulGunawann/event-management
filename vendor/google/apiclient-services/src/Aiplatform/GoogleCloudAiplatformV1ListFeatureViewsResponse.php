<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListFeatureViewsResponse extends \Google\Collection
{
  protected $collection_key = 'featureViews';
  protected $featureViewsType = GoogleCloudAiplatformV1FeatureView::class;
  protected $featureViewsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeatureViews($featureViews)
  {
    $this->featureViews = $featureViews;
  }
  
  public function getFeatureViews()
  {
    return $this->featureViews;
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


class_alias(GoogleCloudAiplatformV1ListFeatureViewsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListFeatureViewsResponse');
