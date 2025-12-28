<?php


namespace Google\Service\CloudSearch;

class FuseboxItemThreadMatchInfo extends \Google\Collection
{
  protected $collection_key = 'matchingItemKey';
  
  public $clusterId;
  
  public $lastMatchingItemId;
  protected $lastMatchingItemKeyType = MultiKey::class;
  protected $lastMatchingItemKeyDataType = '';
  protected $matchingItemKeyType = MultiKey::class;
  protected $matchingItemKeyDataType = 'array';
  protected $rankType = Rank::class;
  protected $rankDataType = '';

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setLastMatchingItemId($lastMatchingItemId)
  {
    $this->lastMatchingItemId = $lastMatchingItemId;
  }
  
  public function getLastMatchingItemId()
  {
    return $this->lastMatchingItemId;
  }
  
  public function setLastMatchingItemKey(MultiKey $lastMatchingItemKey)
  {
    $this->lastMatchingItemKey = $lastMatchingItemKey;
  }
  
  public function getLastMatchingItemKey()
  {
    return $this->lastMatchingItemKey;
  }
  
  public function setMatchingItemKey($matchingItemKey)
  {
    $this->matchingItemKey = $matchingItemKey;
  }
  
  public function getMatchingItemKey()
  {
    return $this->matchingItemKey;
  }
  
  public function setRank(Rank $rank)
  {
    $this->rank = $rank;
  }
  
  public function getRank()
  {
    return $this->rank;
  }
}


class_alias(FuseboxItemThreadMatchInfo::class, 'Google_Service_CloudSearch_FuseboxItemThreadMatchInfo');
