<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaCondition extends \Google\Collection
{
  protected $collection_key = 'queryTerms';
  protected $activeTimeRangeType = GoogleCloudDiscoveryengineV1alphaConditionTimeRange::class;
  protected $activeTimeRangeDataType = 'array';
  
  public $queryRegex;
  protected $queryTermsType = GoogleCloudDiscoveryengineV1alphaConditionQueryTerm::class;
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


class_alias(GoogleCloudDiscoveryengineV1alphaCondition::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaCondition');
