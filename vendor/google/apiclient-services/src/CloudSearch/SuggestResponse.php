<?php


namespace Google\Service\CloudSearch;

class SuggestResponse extends \Google\Collection
{
  protected $collection_key = 'suggestResults';
  protected $suggestResultsType = SuggestResult::class;
  protected $suggestResultsDataType = 'array';

  
  public function setSuggestResults($suggestResults)
  {
    $this->suggestResults = $suggestResults;
  }
  
  public function getSuggestResults()
  {
    return $this->suggestResults;
  }
}


class_alias(SuggestResponse::class, 'Google_Service_CloudSearch_SuggestResponse');
