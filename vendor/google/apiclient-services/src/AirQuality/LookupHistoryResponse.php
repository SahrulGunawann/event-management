<?php


namespace Google\Service\AirQuality;

class LookupHistoryResponse extends \Google\Collection
{
  protected $collection_key = 'hoursInfo';
  protected $hoursInfoType = HourInfo::class;
  protected $hoursInfoDataType = 'array';
  
  public $nextPageToken;
  
  public $regionCode;

  
  public function setHoursInfo($hoursInfo)
  {
    $this->hoursInfo = $hoursInfo;
  }
  
  public function getHoursInfo()
  {
    return $this->hoursInfo;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRegionCode($regionCode)
  {
    $this->regionCode = $regionCode;
  }
  
  public function getRegionCode()
  {
    return $this->regionCode;
  }
}


class_alias(LookupHistoryResponse::class, 'Google_Service_AirQuality_LookupHistoryResponse');
