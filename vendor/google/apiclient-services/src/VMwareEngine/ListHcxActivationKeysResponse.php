<?php


namespace Google\Service\VMwareEngine;

class ListHcxActivationKeysResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $hcxActivationKeysType = HcxActivationKey::class;
  protected $hcxActivationKeysDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setHcxActivationKeys($hcxActivationKeys)
  {
    $this->hcxActivationKeys = $hcxActivationKeys;
  }
  
  public function getHcxActivationKeys()
  {
    return $this->hcxActivationKeys;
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


class_alias(ListHcxActivationKeysResponse::class, 'Google_Service_VMwareEngine_ListHcxActivationKeysResponse');
