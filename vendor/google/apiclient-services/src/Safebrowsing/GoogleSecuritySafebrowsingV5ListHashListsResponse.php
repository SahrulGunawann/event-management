<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5ListHashListsResponse extends \Google\Collection
{
  protected $collection_key = 'hashLists';
  protected $hashListsType = GoogleSecuritySafebrowsingV5HashList::class;
  protected $hashListsDataType = 'array';
  
  public $nextPageToken;

  
  public function setHashLists($hashLists)
  {
    $this->hashLists = $hashLists;
  }
  
  public function getHashLists()
  {
    return $this->hashLists;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleSecuritySafebrowsingV5ListHashListsResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5ListHashListsResponse');
