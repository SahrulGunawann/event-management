<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5BatchGetHashListsResponse extends \Google\Collection
{
  protected $collection_key = 'hashLists';
  protected $hashListsType = GoogleSecuritySafebrowsingV5HashList::class;
  protected $hashListsDataType = 'array';

  
  public function setHashLists($hashLists)
  {
    $this->hashLists = $hashLists;
  }
  
  public function getHashLists()
  {
    return $this->hashLists;
  }
}


class_alias(GoogleSecuritySafebrowsingV5BatchGetHashListsResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5BatchGetHashListsResponse');
