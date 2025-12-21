<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ComputeEnvironmentScoresResponse extends \Google\Collection
{
  protected $collection_key = 'scores';
  
  public $nextPageToken;
  protected $scoresType = GoogleCloudApigeeV1Score::class;
  protected $scoresDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setScores($scores)
  {
    $this->scores = $scores;
  }
  
  public function getScores()
  {
    return $this->scores;
  }
}


class_alias(GoogleCloudApigeeV1ComputeEnvironmentScoresResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ComputeEnvironmentScoresResponse');
