<?php


namespace Google\Service\Drive;

class FileList extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $filesType = DriveFile::class;
  protected $filesDataType = 'array';
  
  public $incompleteSearch;
  
  public $kind;
  
  public $nextPageToken;

  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setIncompleteSearch($incompleteSearch)
  {
    $this->incompleteSearch = $incompleteSearch;
  }
  
  public function getIncompleteSearch()
  {
    return $this->incompleteSearch;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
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


class_alias(FileList::class, 'Google_Service_Drive_FileList');
