<?php


namespace Google\Service\DisplayVideo;

class ListCustomBiddingScriptsResponse extends \Google\Collection
{
  protected $collection_key = 'customBiddingScripts';
  protected $customBiddingScriptsType = CustomBiddingScript::class;
  protected $customBiddingScriptsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCustomBiddingScripts($customBiddingScripts)
  {
    $this->customBiddingScripts = $customBiddingScripts;
  }
  
  public function getCustomBiddingScripts()
  {
    return $this->customBiddingScripts;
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


class_alias(ListCustomBiddingScriptsResponse::class, 'Google_Service_DisplayVideo_ListCustomBiddingScriptsResponse');
