<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1ListRecommendationsResponse extends \Google\Collection
{
  protected $collection_key = 'recommendations';
  
  public $nextPageToken;
  protected $recommendationsType = GoogleCloudRecommenderV1Recommendation::class;
  protected $recommendationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRecommendations($recommendations)
  {
    $this->recommendations = $recommendations;
  }
  
  public function getRecommendations()
  {
    return $this->recommendations;
  }
}


class_alias(GoogleCloudRecommenderV1ListRecommendationsResponse::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1ListRecommendationsResponse');
