<?php


namespace Google\Service\CloudResourceManager;

class ListLiensResponse extends \Google\Collection
{
  protected $collection_key = 'liens';
  protected $liensType = Lien::class;
  protected $liensDataType = 'array';
  
  public $nextPageToken;

  
  public function setLiens($liens)
  {
    $this->liens = $liens;
  }
  
  public function getLiens()
  {
    return $this->liens;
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


class_alias(ListLiensResponse::class, 'Google_Service_CloudResourceManager_ListLiensResponse');
