<?php


namespace Google\Service\DataManager;

class MobileData extends \Google\Collection
{
  protected $collection_key = 'mobileIds';
  
  public $mobileIds;

  
  public function setMobileIds($mobileIds)
  {
    $this->mobileIds = $mobileIds;
  }
  
  public function getMobileIds()
  {
    return $this->mobileIds;
  }
}


class_alias(MobileData::class, 'Google_Service_DataManager_MobileData');
