<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1SecurityProjection extends \Google\Model
{
  
  public $details;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
}


class_alias(GoogleCloudRecommenderV1SecurityProjection::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1SecurityProjection');
