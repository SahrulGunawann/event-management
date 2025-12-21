<?php


namespace Google\Service\CloudSearch;

class SuggestResult extends \Google\Model
{
  protected $peopleSuggestionType = PeopleSuggestion::class;
  protected $peopleSuggestionDataType = '';
  protected $querySuggestionType = QuerySuggestion::class;
  protected $querySuggestionDataType = '';
  protected $sourceType = Source::class;
  protected $sourceDataType = '';
  
  public $suggestedQuery;

  
  public function setPeopleSuggestion(PeopleSuggestion $peopleSuggestion)
  {
    $this->peopleSuggestion = $peopleSuggestion;
  }
  
  public function getPeopleSuggestion()
  {
    return $this->peopleSuggestion;
  }
  
  public function setQuerySuggestion(QuerySuggestion $querySuggestion)
  {
    $this->querySuggestion = $querySuggestion;
  }
  
  public function getQuerySuggestion()
  {
    return $this->querySuggestion;
  }
  
  public function setSource(Source $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setSuggestedQuery($suggestedQuery)
  {
    $this->suggestedQuery = $suggestedQuery;
  }
  
  public function getSuggestedQuery()
  {
    return $this->suggestedQuery;
  }
}


class_alias(SuggestResult::class, 'Google_Service_CloudSearch_SuggestResult');
