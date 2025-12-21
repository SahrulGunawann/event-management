<?php


namespace Google\Service\CloudSearch;

class ObjectOptions extends \Google\Collection
{
  protected $collection_key = 'suggestionFilteringOperators';
  protected $displayOptionsType = ObjectDisplayOptions::class;
  protected $displayOptionsDataType = '';
  protected $freshnessOptionsType = FreshnessOptions::class;
  protected $freshnessOptionsDataType = '';
  
  public $suggestionFilteringOperators;

  
  public function setDisplayOptions(ObjectDisplayOptions $displayOptions)
  {
    $this->displayOptions = $displayOptions;
  }
  
  public function getDisplayOptions()
  {
    return $this->displayOptions;
  }
  
  public function setFreshnessOptions(FreshnessOptions $freshnessOptions)
  {
    $this->freshnessOptions = $freshnessOptions;
  }
  
  public function getFreshnessOptions()
  {
    return $this->freshnessOptions;
  }
  
  public function setSuggestionFilteringOperators($suggestionFilteringOperators)
  {
    $this->suggestionFilteringOperators = $suggestionFilteringOperators;
  }
  
  public function getSuggestionFilteringOperators()
  {
    return $this->suggestionFilteringOperators;
  }
}


class_alias(ObjectOptions::class, 'Google_Service_CloudSearch_ObjectOptions');
