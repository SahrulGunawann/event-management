<?php


namespace Google\Service\CloudSearch;

class SpellResult extends \Google\Model
{
  
  public const SUGGESTION_TYPE_SUGGESTION_TYPE_UNSPECIFIED = 'SUGGESTION_TYPE_UNSPECIFIED';
  
  public const SUGGESTION_TYPE_NON_EMPTY_RESULTS_SPELL_SUGGESTION = 'NON_EMPTY_RESULTS_SPELL_SUGGESTION';
  
  public const SUGGESTION_TYPE_ZERO_RESULTS_FULL_PAGE_REPLACEMENT = 'ZERO_RESULTS_FULL_PAGE_REPLACEMENT';
  
  public $suggestedQuery;
  protected $suggestedQueryHtmlType = SafeHtmlProto::class;
  protected $suggestedQueryHtmlDataType = '';
  
  public $suggestionType;

  
  public function setSuggestedQuery($suggestedQuery)
  {
    $this->suggestedQuery = $suggestedQuery;
  }
  
  public function getSuggestedQuery()
  {
    return $this->suggestedQuery;
  }
  
  public function setSuggestedQueryHtml(SafeHtmlProto $suggestedQueryHtml)
  {
    $this->suggestedQueryHtml = $suggestedQueryHtml;
  }
  
  public function getSuggestedQueryHtml()
  {
    return $this->suggestedQueryHtml;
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


class_alias(SpellResult::class, 'Google_Service_CloudSearch_SpellResult');
