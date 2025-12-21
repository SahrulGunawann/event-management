<?php


namespace Google\Service\BackupforGKE;

class ListRestoreChannelsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $restoreChannelsType = RestoreChannel::class;
  protected $restoreChannelsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRestoreChannels($restoreChannels)
  {
    $this->restoreChannels = $restoreChannels;
  }
  
  public function getRestoreChannels()
  {
    return $this->restoreChannels;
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


class_alias(ListRestoreChannelsResponse::class, 'Google_Service_BackupforGKE_ListRestoreChannelsResponse');
