<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResult extends \Google\Collection
{
  protected $collection_key = 'refinementAttributes';
  
  public $followUpQuestions;
  protected $refinementAttributesType = GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResultRefinementAttribute::class;
  protected $refinementAttributesDataType = 'array';

  
  public function setFollowUpQuestions($followUpQuestions)
  {
    $this->followUpQuestions = $followUpQuestions;
  }
  
  public function getFollowUpQuestions()
  {
    return $this->followUpQuestions;
  }
  
  public function setRefinementAttributes($refinementAttributes)
  {
    $this->refinementAttributes = $refinementAttributes;
  }
  
  public function getRefinementAttributes()
  {
    return $this->refinementAttributes;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResult::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchResponseGuidedSearchResult');
