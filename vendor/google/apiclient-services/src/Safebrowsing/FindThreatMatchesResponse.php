<?php


namespace Google\Service\Safebrowsing;

class FindThreatMatchesResponse extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $matchesType = ThreatMatch::class;
  protected $matchesDataType = 'array';
  public $matches;

  
  public function setMatches($matches)
  {
    $this->matches = $matches;
  }
  
  public function getMatches()
  {
    return $this->matches;
  }
}


class_alias(FindThreatMatchesResponse::class, 'Google_Service_Safebrowsing_FindThreatMatchesResponse');
