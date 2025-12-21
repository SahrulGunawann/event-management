<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2MuteInfo extends \Google\Collection
{
  protected $collection_key = 'dynamicMuteRecords';
  protected $dynamicMuteRecordsType = GoogleCloudSecuritycenterV2DynamicMuteRecord::class;
  protected $dynamicMuteRecordsDataType = 'array';
  protected $staticMuteType = GoogleCloudSecuritycenterV2StaticMute::class;
  protected $staticMuteDataType = '';

  
  public function setDynamicMuteRecords($dynamicMuteRecords)
  {
    $this->dynamicMuteRecords = $dynamicMuteRecords;
  }
  
  public function getDynamicMuteRecords()
  {
    return $this->dynamicMuteRecords;
  }
  
  public function setStaticMute(GoogleCloudSecuritycenterV2StaticMute $staticMute)
  {
    $this->staticMute = $staticMute;
  }
  
  public function getStaticMute()
  {
    return $this->staticMute;
  }
}


class_alias(GoogleCloudSecuritycenterV2MuteInfo::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2MuteInfo');
