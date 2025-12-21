<?php


namespace Google\Service\ToolResults;

class SuggestionClusterProto extends \Google\Collection
{
  public const CATEGORY_unknownCategory = 'unknownCategory';
  public const CATEGORY_contentLabeling = 'contentLabeling';
  public const CATEGORY_touchTargetSize = 'touchTargetSize';
  public const CATEGORY_lowContrast = 'lowContrast';
  public const CATEGORY_implementation = 'implementation';
  protected $collection_key = 'suggestions';
  
  public $category;
  protected $suggestionsType = SuggestionProto::class;
  protected $suggestionsDataType = 'array';

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setSuggestions($suggestions)
  {
    $this->suggestions = $suggestions;
  }
  
  public function getSuggestions()
  {
    return $this->suggestions;
  }
}


class_alias(SuggestionClusterProto::class, 'Google_Service_ToolResults_SuggestionClusterProto');
