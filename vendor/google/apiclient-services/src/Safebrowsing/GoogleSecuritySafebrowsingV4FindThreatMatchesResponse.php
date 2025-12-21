<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FindThreatMatchesResponse extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $matchesType = GoogleSecuritySafebrowsingV4ThreatMatch::class;
  protected $matchesDataType = 'array';

  
  public function setMatches($matches)
  {
    $this->matches = $matches;
  }
  
  public function getMatches()
  {
    return $this->matches;
  }
}


class_alias(GoogleSecuritySafebrowsingV4FindThreatMatchesResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FindThreatMatchesResponse');
