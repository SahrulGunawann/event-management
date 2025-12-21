<?php


namespace Google\Service\SecureSourceManager;

class ListHooksResponse extends \Google\Collection
{
  protected $collection_key = 'hooks';
  protected $hooksType = Hook::class;
  protected $hooksDataType = 'array';
  
  public $nextPageToken;

  
  public function setHooks($hooks)
  {
    $this->hooks = $hooks;
  }
  
  public function getHooks()
  {
    return $this->hooks;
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


class_alias(ListHooksResponse::class, 'Google_Service_SecureSourceManager_ListHooksResponse');
