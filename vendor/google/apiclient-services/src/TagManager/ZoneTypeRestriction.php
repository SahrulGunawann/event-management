<?php


namespace Google\Service\TagManager;

class ZoneTypeRestriction extends \Google\Collection
{
  protected $collection_key = 'whitelistedTypeId';
  
  public $enable;
  
  public $whitelistedTypeId;

  
  public function setEnable($enable)
  {
    $this->enable = $enable;
  }
  
  public function getEnable()
  {
    return $this->enable;
  }
  
  public function setWhitelistedTypeId($whitelistedTypeId)
  {
    $this->whitelistedTypeId = $whitelistedTypeId;
  }
  
  public function getWhitelistedTypeId()
  {
    return $this->whitelistedTypeId;
  }
}


class_alias(ZoneTypeRestriction::class, 'Google_Service_TagManager_ZoneTypeRestriction');
