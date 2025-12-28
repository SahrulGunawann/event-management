<?php


namespace Google\Service\CloudSearch;

class AuthorizedItemId extends \Google\Model
{
  
  public $id;
  
  public $resourceKey;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setResourceKey($resourceKey)
  {
    $this->resourceKey = $resourceKey;
  }
  
  public function getResourceKey()
  {
    return $this->resourceKey;
  }
}


class_alias(AuthorizedItemId::class, 'Google_Service_CloudSearch_AuthorizedItemId');
