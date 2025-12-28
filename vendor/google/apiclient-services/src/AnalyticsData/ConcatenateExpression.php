<?php


namespace Google\Service\AnalyticsData;

class ConcatenateExpression extends \Google\Collection
{
  protected $collection_key = 'dimensionNames';
  
  public $delimiter;
  
  public $dimensionNames;

  
  public function setDelimiter($delimiter)
  {
    $this->delimiter = $delimiter;
  }
  
  public function getDelimiter()
  {
    return $this->delimiter;
  }
  
  public function setDimensionNames($dimensionNames)
  {
    $this->dimensionNames = $dimensionNames;
  }
  
  public function getDimensionNames()
  {
    return $this->dimensionNames;
  }
}


class_alias(ConcatenateExpression::class, 'Google_Service_AnalyticsData_ConcatenateExpression');
