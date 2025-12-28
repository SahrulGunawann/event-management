<?php


namespace Google\Service\Dfareporting;

class RequestValue extends \Google\Collection
{
  protected $collection_key = 'userAttributeIds';
  
  public $excludeFromUserAttributeIds;
  
  public $key;
  
  public $userAttributeIds;

  
  public function setExcludeFromUserAttributeIds($excludeFromUserAttributeIds)
  {
    $this->excludeFromUserAttributeIds = $excludeFromUserAttributeIds;
  }
  
  public function getExcludeFromUserAttributeIds()
  {
    return $this->excludeFromUserAttributeIds;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setUserAttributeIds($userAttributeIds)
  {
    $this->userAttributeIds = $userAttributeIds;
  }
  
  public function getUserAttributeIds()
  {
    return $this->userAttributeIds;
  }
}


class_alias(RequestValue::class, 'Google_Service_Dfareporting_RequestValue');
