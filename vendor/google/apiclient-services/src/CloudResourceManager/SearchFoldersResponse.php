<?php


namespace Google\Service\CloudResourceManager;

class SearchFoldersResponse extends \Google\Collection
{
  protected $collection_key = 'folders';
  protected $foldersType = Folder::class;
  protected $foldersDataType = 'array';
  
  public $nextPageToken;

  
  public function setFolders($folders)
  {
    $this->folders = $folders;
  }
  
  public function getFolders()
  {
    return $this->folders;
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


class_alias(SearchFoldersResponse::class, 'Google_Service_CloudResourceManager_SearchFoldersResponse');
