<?php


namespace Google\Service\MigrationCenterAPI;

class ListErrorFramesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $errorFramesType = ErrorFrame::class;
  protected $errorFramesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setErrorFrames($errorFrames)
  {
    $this->errorFrames = $errorFrames;
  }
  
  public function getErrorFrames()
  {
    return $this->errorFrames;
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


class_alias(ListErrorFramesResponse::class, 'Google_Service_MigrationCenterAPI_ListErrorFramesResponse');
