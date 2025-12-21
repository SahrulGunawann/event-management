<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1ReliabilityProjection extends \Google\Collection
{
  protected $collection_key = 'risks';
  
  public $details;
  
  public $risks;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setRisks($risks)
  {
    $this->risks = $risks;
  }
  
  public function getRisks()
  {
    return $this->risks;
  }
}


class_alias(GoogleCloudRecommenderV1ReliabilityProjection::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1ReliabilityProjection');
