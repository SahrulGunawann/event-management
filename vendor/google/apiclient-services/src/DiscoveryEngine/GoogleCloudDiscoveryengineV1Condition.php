<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1Condition extends \Google\Collection
{
  protected $collection_key = 'queryTerms';
  protected $activeTimeRangeType = GoogleCloudDiscoveryengineV1ConditionTimeRange::class;
  protected $activeTimeRangeDataType = 'array';
  
  public $queryRegex;
  protected $queryTermsType = GoogleCloudDiscoveryengineV1ConditionQueryTerm::class;
  protected $queryTermsDataType = 'array';

  
  public function setActiveTimeRange($activeTimeRange)
  {
    $this->activeTimeRange = $activeTimeRange;
  }
  
  public function getActiveTimeRange()
  {
    return $this->activeTimeRange;
  }
  
  public function setQueryRegex($queryRegex)
  {
    $this->queryRegex = $queryRegex;
  }
  
  public function getQueryRegex()
  {
    return $this->queryRegex;
  }
  
  public function setQueryTerms($queryTerms)
  {
    $this->queryTerms = $queryTerms;
  }
  
  public function getQueryTerms()
  {
    return $this->queryTerms;
  }
}


class_alias(GoogleCloudDiscoveryengineV1Condition::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1Condition');
