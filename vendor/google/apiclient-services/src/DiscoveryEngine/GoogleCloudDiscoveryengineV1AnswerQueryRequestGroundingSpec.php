<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AnswerQueryRequestGroundingSpec extends \Google\Model
{
  
  public const FILTERING_LEVEL_FILTERING_LEVEL_UNSPECIFIED = 'FILTERING_LEVEL_UNSPECIFIED';
  
  public const FILTERING_LEVEL_FILTERING_LEVEL_LOW = 'FILTERING_LEVEL_LOW';
  
  public const FILTERING_LEVEL_FILTERING_LEVEL_HIGH = 'FILTERING_LEVEL_HIGH';
  
  public $filteringLevel;
  
  public $includeGroundingSupports;

  
  public function setFilteringLevel($filteringLevel)
  {
    $this->filteringLevel = $filteringLevel;
  }
  
  public function getFilteringLevel()
  {
    return $this->filteringLevel;
  }
  
  public function setIncludeGroundingSupports($includeGroundingSupports)
  {
    $this->includeGroundingSupports = $includeGroundingSupports;
  }
  
  public function getIncludeGroundingSupports()
  {
    return $this->includeGroundingSupports;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AnswerQueryRequestGroundingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AnswerQueryRequestGroundingSpec');
