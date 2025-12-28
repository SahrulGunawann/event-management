<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVisionErrorAnalysisConfig extends \Google\Model
{
  
  public const QUERY_TYPE_QUERY_TYPE_UNSPECIFIED = 'QUERY_TYPE_UNSPECIFIED';
  
  public const QUERY_TYPE_QUERY_TYPE_ALL_SIMILAR = 'QUERY_TYPE_ALL_SIMILAR';
  
  public const QUERY_TYPE_QUERY_TYPE_SAME_CLASS_SIMILAR = 'QUERY_TYPE_SAME_CLASS_SIMILAR';
  
  public const QUERY_TYPE_QUERY_TYPE_SAME_CLASS_DISSIMILAR = 'QUERY_TYPE_SAME_CLASS_DISSIMILAR';
  
  public $exampleCount;
  
  public $queryType;

  
  public function setExampleCount($exampleCount)
  {
    $this->exampleCount = $exampleCount;
  }
  
  public function getExampleCount()
  {
    return $this->exampleCount;
  }
  
  public function setQueryType($queryType)
  {
    $this->queryType = $queryType;
  }
  
  public function getQueryType()
  {
    return $this->queryType;
  }
}


class_alias(XPSVisionErrorAnalysisConfig::class, 'Google_Service_CloudNaturalLanguage_XPSVisionErrorAnalysisConfig');
