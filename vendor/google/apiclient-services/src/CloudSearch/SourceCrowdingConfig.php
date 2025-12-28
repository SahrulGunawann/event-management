<?php


namespace Google\Service\CloudSearch;

class SourceCrowdingConfig extends \Google\Model
{
  
  public $numResults;
  
  public $numSuggestions;

  
  public function setNumResults($numResults)
  {
    $this->numResults = $numResults;
  }
  
  public function getNumResults()
  {
    return $this->numResults;
  }
  
  public function setNumSuggestions($numSuggestions)
  {
    $this->numSuggestions = $numSuggestions;
  }
  
  public function getNumSuggestions()
  {
    return $this->numSuggestions;
  }
}


class_alias(SourceCrowdingConfig::class, 'Google_Service_CloudSearch_SourceCrowdingConfig');
