<?php


namespace Google\Service\Safebrowsing;

class FindFullHashesResponse extends \Google\Collection
{
  protected $collection_key = 'matches';
  protected $matchesType = ThreatMatch::class;
  protected $matchesDataType = 'array';
  public $matches;
  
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


class_alias(FindFullHashesResponse::class, 'Google_Service_Safebrowsing_FindFullHashesResponse');
