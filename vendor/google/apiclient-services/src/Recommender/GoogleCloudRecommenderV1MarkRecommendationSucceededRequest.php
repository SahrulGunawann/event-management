<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1MarkRecommendationSucceededRequest extends \Google\Model
{
  
  public $etag;
  
  public $stateMetadata;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setStateMetadata($stateMetadata)
  {
    $this->stateMetadata = $stateMetadata;
  }
  
  public function getStateMetadata()
  {
    return $this->stateMetadata;
  }
}


class_alias(GoogleCloudRecommenderV1MarkRecommendationSucceededRequest::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1MarkRecommendationSucceededRequest');
