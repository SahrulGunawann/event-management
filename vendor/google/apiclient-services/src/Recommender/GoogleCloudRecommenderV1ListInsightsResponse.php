<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1ListInsightsResponse extends \Google\Collection
{
  protected $collection_key = 'insights';
  protected $insightsType = GoogleCloudRecommenderV1Insight::class;
  protected $insightsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInsights($insights)
  {
    $this->insights = $insights;
  }
  
  public function getInsights()
  {
    return $this->insights;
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


class_alias(GoogleCloudRecommenderV1ListInsightsResponse::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1ListInsightsResponse');
