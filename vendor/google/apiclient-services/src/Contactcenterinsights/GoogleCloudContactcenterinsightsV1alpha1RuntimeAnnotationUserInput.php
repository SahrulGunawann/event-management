<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1RuntimeAnnotationUserInput extends \Google\Model
{
  
  public const QUERY_SOURCE_QUERY_SOURCE_UNSPECIFIED = 'QUERY_SOURCE_UNSPECIFIED';
  
  public const QUERY_SOURCE_AGENT_QUERY = 'AGENT_QUERY';
  
  public const QUERY_SOURCE_SUGGESTED_QUERY = 'SUGGESTED_QUERY';
  
  public $generatorName;
  
  public $query;
  
  public $querySource;

  
  public function setGeneratorName($generatorName)
  {
    $this->generatorName = $generatorName;
  }
  
  public function getGeneratorName()
  {
    return $this->generatorName;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setQuerySource($querySource)
  {
    $this->querySource = $querySource;
  }
  
  public function getQuerySource()
  {
    return $this->querySource;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1RuntimeAnnotationUserInput::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1RuntimeAnnotationUserInput');
