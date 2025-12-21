<?php


namespace Google\Service\SecureSourceManager;

class ListPullRequestFileDiffsResponse extends \Google\Collection
{
  protected $collection_key = 'fileDiffs';
  protected $fileDiffsType = FileDiff::class;
  protected $fileDiffsDataType = 'array';
  
  public $nextPageToken;

  
  public function setFileDiffs($fileDiffs)
  {
    $this->fileDiffs = $fileDiffs;
  }
  
  public function getFileDiffs()
  {
    return $this->fileDiffs;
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


class_alias(ListPullRequestFileDiffsResponse::class, 'Google_Service_SecureSourceManager_ListPullRequestFileDiffsResponse');
