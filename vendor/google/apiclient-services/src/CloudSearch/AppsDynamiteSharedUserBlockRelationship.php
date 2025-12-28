<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedUserBlockRelationship extends \Google\Model
{
  
  public $hasBlockedRequester;
  
  public $isBlockedByRequester;

  
  public function setHasBlockedRequester($hasBlockedRequester)
  {
    $this->hasBlockedRequester = $hasBlockedRequester;
  }
  
  public function getHasBlockedRequester()
  {
    return $this->hasBlockedRequester;
  }
  
  public function setIsBlockedByRequester($isBlockedByRequester)
  {
    $this->isBlockedByRequester = $isBlockedByRequester;
  }
  
  public function getIsBlockedByRequester()
  {
    return $this->isBlockedByRequester;
  }
}


class_alias(AppsDynamiteSharedUserBlockRelationship::class, 'Google_Service_CloudSearch_AppsDynamiteSharedUserBlockRelationship');
