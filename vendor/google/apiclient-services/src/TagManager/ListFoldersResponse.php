<?php


namespace Google\Service\TagManager;

class ListFoldersResponse extends \Google\Collection
{
  protected $collection_key = 'folder';
  protected $folderType = Folder::class;
  protected $folderDataType = 'array';
  
  public $nextPageToken;

  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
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


class_alias(ListFoldersResponse::class, 'Google_Service_TagManager_ListFoldersResponse');
