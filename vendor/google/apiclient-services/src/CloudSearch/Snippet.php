<?php


namespace Google\Service\CloudSearch;

class Snippet extends \Google\Collection
{
  protected $collection_key = 'matchRanges';
  protected $matchRangesType = MatchRange::class;
  protected $matchRangesDataType = 'array';
  
  public $snippet;

  
  public function setMatchRanges($matchRanges)
  {
    $this->matchRanges = $matchRanges;
  }
  
  public function getMatchRanges()
  {
    return $this->matchRanges;
  }
  
  public function setSnippet($snippet)
  {
    $this->snippet = $snippet;
  }
  
  public function getSnippet()
  {
    return $this->snippet;
  }
}


class_alias(Snippet::class, 'Google_Service_CloudSearch_Snippet');
