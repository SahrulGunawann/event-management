<?php


namespace Google\Service\Container;

class GetJSONWebKeysResponse extends \Google\Collection
{
  protected $collection_key = 'keys';
  protected $cacheHeaderType = HttpCacheControlResponseHeader::class;
  protected $cacheHeaderDataType = '';
  protected $keysType = Jwk::class;
  protected $keysDataType = 'array';

  
  public function setCacheHeader(HttpCacheControlResponseHeader $cacheHeader)
  {
    $this->cacheHeader = $cacheHeader;
  }
  
  public function getCacheHeader()
  {
    return $this->cacheHeader;
  }
  
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  
  public function getKeys()
  {
    return $this->keys;
  }
}


class_alias(GetJSONWebKeysResponse::class, 'Google_Service_Container_GetJSONWebKeysResponse');
