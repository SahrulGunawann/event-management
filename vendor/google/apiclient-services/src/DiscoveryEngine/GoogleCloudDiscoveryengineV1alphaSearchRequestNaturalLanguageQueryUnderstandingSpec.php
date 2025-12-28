<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestNaturalLanguageQueryUnderstandingSpec extends \Google\Collection
{
  
  public const EXTRACTED_FILTER_BEHAVIOR_EXTRACTED_FILTER_BEHAVIOR_UNSPECIFIED = 'EXTRACTED_FILTER_BEHAVIOR_UNSPECIFIED';
  
  public const EXTRACTED_FILTER_BEHAVIOR_HARD_FILTER = 'HARD_FILTER';
  
  public const EXTRACTED_FILTER_BEHAVIOR_SOFT_BOOST = 'SOFT_BOOST';
  
  public const FILTER_EXTRACTION_CONDITION_CONDITION_UNSPECIFIED = 'CONDITION_UNSPECIFIED';
  
  public const FILTER_EXTRACTION_CONDITION_DISABLED = 'DISABLED';
  
  public const FILTER_EXTRACTION_CONDITION_ENABLED = 'ENABLED';
  protected $collection_key = 'geoSearchQueryDetectionFieldNames';
  
  public $allowedFieldNames;
  
  public $extractedFilterBehavior;
  
  public $filterExtractionCondition;
  
  public $geoSearchQueryDetectionFieldNames;

  
  public function setAllowedFieldNames($allowedFieldNames)
  {
    $this->allowedFieldNames = $allowedFieldNames;
  }
  
  public function getAllowedFieldNames()
  {
    return $this->allowedFieldNames;
  }
  
  public function setExtractedFilterBehavior($extractedFilterBehavior)
  {
    $this->extractedFilterBehavior = $extractedFilterBehavior;
  }
  
  public function getExtractedFilterBehavior()
  {
    return $this->extractedFilterBehavior;
  }
  
  public function setFilterExtractionCondition($filterExtractionCondition)
  {
    $this->filterExtractionCondition = $filterExtractionCondition;
  }
  
  public function getFilterExtractionCondition()
  {
    return $this->filterExtractionCondition;
  }
  
  public function setGeoSearchQueryDetectionFieldNames($geoSearchQueryDetectionFieldNames)
  {
    $this->geoSearchQueryDetectionFieldNames = $geoSearchQueryDetectionFieldNames;
  }
  
  public function getGeoSearchQueryDetectionFieldNames()
  {
    return $this->geoSearchQueryDetectionFieldNames;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestNaturalLanguageQueryUnderstandingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestNaturalLanguageQueryUnderstandingSpec');
