<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2CompleteQueryResponseRecentSearchResult extends \Google\Model
{
  
  public $recentSearch;

  
  public function setRecentSearch($recentSearch)
  {
    $this->recentSearch = $recentSearch;
  }
  
  public function getRecentSearch()
  {
    return $this->recentSearch;
  }
}


class_alias(GoogleCloudRetailV2CompleteQueryResponseRecentSearchResult::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2CompleteQueryResponseRecentSearchResult');
