<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FindFullHashesResponse extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $matchesType = GoogleSecuritySafebrowsingV4ThreatMatch::class;
  protected $matchesDataType = 'array';
  
  public $minimumWaitDuration;
  
  public $negativeCacheDuration;

  
  public function setMatches($matches)
  {
    $this->matches = $matches;
  }
  
  public function getMatches()
  {
    return $this->matches;
  }
  
  public function setMinimumWaitDuration($minimumWaitDuration)
  {
    $this->minimumWaitDuration = $minimumWaitDuration;
  }
  
  public function getMinimumWaitDuration()
  {
    return $this->minimumWaitDuration;
  }
  
  public function setNegativeCacheDuration($negativeCacheDuration)
  {
    $this->negativeCacheDuration = $negativeCacheDuration;
  }
  
  public function getNegativeCacheDuration()
  {
    return $this->negativeCacheDuration;
  }
}


class_alias(GoogleSecuritySafebrowsingV4FindFullHashesResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FindFullHashesResponse');
