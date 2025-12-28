<?php


namespace Google\Service\SecureSourceManager;

class FetchTreeResponse extends \Google\Collection
{
  protected $collection_key = 'treeEntries';
  
  public $nextPageToken;
  protected $treeEntriesType = TreeEntry::class;
  protected $treeEntriesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTreeEntries($treeEntries)
  {
    $this->treeEntries = $treeEntries;
  }
  
  public function getTreeEntries()
  {
    return $this->treeEntries;
  }
}


class_alias(FetchTreeResponse::class, 'Google_Service_SecureSourceManager_FetchTreeResponse');
