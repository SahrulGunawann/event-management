<?php


namespace Google\Service\ApiKeysService;

class V2GetKeyStringResponse extends \Google\Model
{
  
  public $keyString;

  
  public function setKeyString($keyString)
  {
    $this->keyString = $keyString;
  }
  
  public function getKeyString()
  {
    return $this->keyString;
  }
}


class_alias(V2GetKeyStringResponse::class, 'Google_Service_ApiKeysService_V2GetKeyStringResponse');
