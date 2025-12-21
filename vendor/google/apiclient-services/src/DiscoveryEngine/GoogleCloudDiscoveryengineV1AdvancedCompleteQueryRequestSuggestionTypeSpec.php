<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequestSuggestionTypeSpec extends \Google\Model
{
  
  public const SUGGESTION_TYPE_SUGGESTION_TYPE_UNSPECIFIED = 'SUGGESTION_TYPE_UNSPECIFIED';
  
  public const SUGGESTION_TYPE_QUERY = 'QUERY';
  
  public const SUGGESTION_TYPE_PEOPLE = 'PEOPLE';
  
  public const SUGGESTION_TYPE_CONTENT = 'CONTENT';
  
  public const SUGGESTION_TYPE_RECENT_SEARCH = 'RECENT_SEARCH';
  
  public const SUGGESTION_TYPE_GOOGLE_WORKSPACE = 'GOOGLE_WORKSPACE';
  
  public $maxSuggestions;
  
  public $suggestionType;

  
  public function setMaxSuggestions($maxSuggestions)
  {
    $this->maxSuggestions = $maxSuggestions;
  }
  
  public function getMaxSuggestions()
  {
    return $this->maxSuggestions;
  }
  
  public function setSuggestionType($suggestionType)
  {
    $this->suggestionType = $suggestionType;
  }
  
  public function getSuggestionType()
  {
    return $this->suggestionType;
  }
}


class_alias(GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequestSuggestionTypeSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1AdvancedCompleteQueryRequestSuggestionTypeSpec');
