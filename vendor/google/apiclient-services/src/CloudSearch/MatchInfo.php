<?php


namespace Google\Service\CloudSearch;

class MatchInfo extends \Google\Collection
{
  protected $collection_key = 'matchingImageReferenceKey';
  
  public $matchingImageReferenceKey;

  
  public function setMatchingImageReferenceKey($matchingImageReferenceKey)
  {
    $this->matchingImageReferenceKey = $matchingImageReferenceKey;
  }
  
  public function getMatchingImageReferenceKey()
  {
    return $this->matchingImageReferenceKey;
  }
}


class_alias(MatchInfo::class, 'Google_Service_CloudSearch_MatchInfo');
