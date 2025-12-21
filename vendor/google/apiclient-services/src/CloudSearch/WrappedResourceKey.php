<?php


namespace Google\Service\CloudSearch;

class WrappedResourceKey extends \Google\Model
{
  
  public $resourceKey;

  
  public function setResourceKey($resourceKey)
  {
    $this->resourceKey = $resourceKey;
  }
  
  public function getResourceKey()
  {
    return $this->resourceKey;
  }
}


class_alias(WrappedResourceKey::class, 'Google_Service_CloudSearch_WrappedResourceKey');
