<?php


namespace Google\Service\Pollen;

class LookupForecastResponse extends \Google\Collection
{
  protected $collection_key = 'dailyInfo';
  protected $dailyInfoType = DayInfo::class;
  protected $dailyInfoDataType = 'array';
  
  public $nextPageToken;
  
  public $regionCode;

  
  public function setDailyInfo($dailyInfo)
  {
    $this->dailyInfo = $dailyInfo;
  }
  
  public function getDailyInfo()
  {
    return $this->dailyInfo;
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


class_alias(LookupForecastResponse::class, 'Google_Service_Pollen_LookupForecastResponse');
