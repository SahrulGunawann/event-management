<?php


namespace Google\Service\Recommender;

class GoogleCloudRecommenderV1ValueMatcher extends \Google\Model
{
  
  public $matchesPattern;

  
  public function setMatchesPattern($matchesPattern)
  {
    $this->matchesPattern = $matchesPattern;
  }
  
  public function getMatchesPattern()
  {
    return $this->matchesPattern;
  }
}


class_alias(GoogleCloudRecommenderV1ValueMatcher::class, 'Google_Service_Recommender_GoogleCloudRecommenderV1ValueMatcher');
