<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Claim extends \Google\Collection
{
  protected $collection_key = 'factIndexes';
  
  public $endIndex;
  
  public $factIndexes;
  
  public $score;
  
  public $startIndex;

  
  public function setEndIndex($endIndex)
  {
    $this->endIndex = $endIndex;
  }
  
  public function getEndIndex()
  {
    return $this->endIndex;
  }
  
  public function setFactIndexes($factIndexes)
  {
    $this->factIndexes = $factIndexes;
  }
  
  public function getFactIndexes()
  {
    return $this->factIndexes;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setStartIndex($startIndex)
  {
    $this->startIndex = $startIndex;
  }
  
  public function getStartIndex()
  {
    return $this->startIndex;
  }
}


class_alias(GoogleCloudAiplatformV1Claim::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Claim');
