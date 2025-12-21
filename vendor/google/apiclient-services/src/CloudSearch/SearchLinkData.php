<?php


namespace Google\Service\CloudSearch;

class SearchLinkData extends \Google\Model
{
  
  public $kgEntityConfidence;
  
  public $mid;
  
  public $queryBroadnessScore;

  
  public function setKgEntityConfidence($kgEntityConfidence)
  {
    $this->kgEntityConfidence = $kgEntityConfidence;
  }
  
  public function getKgEntityConfidence()
  {
    return $this->kgEntityConfidence;
  }
  
  public function setMid($mid)
  {
    $this->mid = $mid;
  }
  
  public function getMid()
  {
    return $this->mid;
  }
  
  public function setQueryBroadnessScore($queryBroadnessScore)
  {
    $this->queryBroadnessScore = $queryBroadnessScore;
  }
  
  public function getQueryBroadnessScore()
  {
    return $this->queryBroadnessScore;
  }
}


class_alias(SearchLinkData::class, 'Google_Service_CloudSearch_SearchLinkData');
