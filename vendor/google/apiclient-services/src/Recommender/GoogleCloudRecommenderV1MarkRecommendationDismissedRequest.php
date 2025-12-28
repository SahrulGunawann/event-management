<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1MarkRecommendationDismissedRequest extends \Google\Model
{
  
  public $etag;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
}


class_alias(GoogleCloudRecommenderV1MarkRecommendationDismissedRequest::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1MarkRecommendationDismissedRequest');
