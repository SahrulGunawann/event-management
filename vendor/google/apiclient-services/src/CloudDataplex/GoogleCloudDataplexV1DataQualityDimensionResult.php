<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityDimensionResult extends \Google\Model
{
  protected $dimensionType = GoogleCloudDataplexV1DataQualityDimension::class;
  protected $dimensionDataType = '';
  
  public $passed;
  
  public $score;

  
  public function setDimension(GoogleCloudDataplexV1DataQualityDimension $dimension)
  {
    $this->dimension = $dimension;
  }
  
  public function getDimension()
  {
    return $this->dimension;
  }
  
  public function setPassed($passed)
  {
    $this->passed = $passed;
  }
  
  public function getPassed()
  {
    return $this->passed;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
}


class_alias(GoogleCloudDataplexV1DataQualityDimensionResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityDimensionResult');
