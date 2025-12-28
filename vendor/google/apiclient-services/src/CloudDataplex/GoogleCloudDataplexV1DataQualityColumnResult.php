<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1DataQualityColumnResult extends \Google\Collection
{
  protected $collection_key = 'dimensions';
  
  public $column;
  protected $dimensionsType = GoogleCloudDataplexV1DataQualityDimensionResult::class;
  protected $dimensionsDataType = 'array';
  
  public $passed;
  
  public $score;

  
  public function setColumn($column)
  {
    $this->column = $column;
  }
  
  public function getColumn()
  {
    return $this->column;
  }
  
  public function setDimensions($dimensions)
  {
    $this->dimensions = $dimensions;
  }
  
  public function getDimensions()
  {
    return $this->dimensions;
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


class_alias(GoogleCloudDataplexV1DataQualityColumnResult::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1DataQualityColumnResult');
