<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ScoreComponent extends \Google\Collection
{
  protected $collection_key = 'recommendations';
  
  public $calculateTime;
  
  public $dataCaptureTime;
  
  public $drilldownPaths;
  protected $recommendationsType = GoogleCloudApigeeV1ScoreComponentRecommendation::class;
  protected $recommendationsDataType = 'array';
  
  public $score;
  
  public $scorePath;

  
  public function setCalculateTime($calculateTime)
  {
    $this->calculateTime = $calculateTime;
  }
  
  public function getCalculateTime()
  {
    return $this->calculateTime;
  }
  
  public function setDataCaptureTime($dataCaptureTime)
  {
    $this->dataCaptureTime = $dataCaptureTime;
  }
  
  public function getDataCaptureTime()
  {
    return $this->dataCaptureTime;
  }
  
  public function setDrilldownPaths($drilldownPaths)
  {
    $this->drilldownPaths = $drilldownPaths;
  }
  
  public function getDrilldownPaths()
  {
    return $this->drilldownPaths;
  }
  
  public function setRecommendations($recommendations)
  {
    $this->recommendations = $recommendations;
  }
  
  public function getRecommendations()
  {
    return $this->recommendations;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setScorePath($scorePath)
  {
    $this->scorePath = $scorePath;
  }
  
  public function getScorePath()
  {
    return $this->scorePath;
  }
}


class_alias(GoogleCloudApigeeV1ScoreComponent::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ScoreComponent');
