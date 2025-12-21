<?php


namespace Google\Service\SecurityCommandCenter;

class MuteInfo extends \Google\Collection
{
  protected $collection_key = 'dynamicMuteRecords';
  protected $dynamicMuteRecordsType = DynamicMuteRecord::class;
  protected $dynamicMuteRecordsDataType = 'array';
  protected $staticMuteType = StaticMute::class;
  protected $staticMuteDataType = '';

  
  public function setDynamicMuteRecords($dynamicMuteRecords)
  {
    $this->dynamicMuteRecords = $dynamicMuteRecords;
  }
  
  public function getDynamicMuteRecords()
  {
    return $this->dynamicMuteRecords;
  }
  
  public function setStaticMute(StaticMute $staticMute)
  {
    $this->staticMute = $staticMute;
  }
  
  public function getStaticMute()
  {
    return $this->staticMute;
  }
}


class_alias(MuteInfo::class, 'Google_Service_SecurityCommandCenter_MuteInfo');
