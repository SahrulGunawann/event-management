<?php


namespace Google\Service\Dfareporting;

class DynamicTargetingKeysListResponse extends \Google\Collection
{
  protected $collection_key = 'dynamicTargetingKeys';
  protected $dynamicTargetingKeysType = DynamicTargetingKey::class;
  protected $dynamicTargetingKeysDataType = 'array';
  
  public $kind;

  
  public function setDynamicTargetingKeys($dynamicTargetingKeys)
  {
    $this->dynamicTargetingKeys = $dynamicTargetingKeys;
  }
  
  public function getDynamicTargetingKeys()
  {
    return $this->dynamicTargetingKeys;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(DynamicTargetingKeysListResponse::class, 'Google_Service_Dfareporting_DynamicTargetingKeysListResponse');
