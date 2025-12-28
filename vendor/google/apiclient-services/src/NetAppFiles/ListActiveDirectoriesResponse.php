<?php


namespace Google\Service\NetAppFiles;

class ListActiveDirectoriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $activeDirectoriesType = ActiveDirectory::class;
  protected $activeDirectoriesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setActiveDirectories($activeDirectories)
  {
    $this->activeDirectories = $activeDirectories;
  }
  
  public function getActiveDirectories()
  {
    return $this->activeDirectories;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListActiveDirectoriesResponse::class, 'Google_Service_NetAppFiles_ListActiveDirectoriesResponse');
