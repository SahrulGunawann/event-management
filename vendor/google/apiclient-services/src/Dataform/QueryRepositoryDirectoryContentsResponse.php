<?php


namespace Google\Service\Dataform;

class QueryRepositoryDirectoryContentsResponse extends \Google\Collection
{
  protected $collection_key = 'directoryEntries';
  protected $directoryEntriesType = DirectoryEntry::class;
  protected $directoryEntriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setDirectoryEntries($directoryEntries)
  {
    $this->directoryEntries = $directoryEntries;
  }
  
  public function getDirectoryEntries()
  {
    return $this->directoryEntries;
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


class_alias(QueryRepositoryDirectoryContentsResponse::class, 'Google_Service_Dataform_QueryRepositoryDirectoryContentsResponse');
