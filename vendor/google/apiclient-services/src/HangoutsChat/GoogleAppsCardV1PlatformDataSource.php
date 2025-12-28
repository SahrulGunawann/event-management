<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1PlatformDataSource extends \Google\Model
{
  
  public const COMMON_DATA_SOURCE_UNKNOWN = 'UNKNOWN';
  
  public const COMMON_DATA_SOURCE_USER = 'USER';
  
  public $commonDataSource;
  protected $hostAppDataSourceType = HostAppDataSourceMarkup::class;
  protected $hostAppDataSourceDataType = '';

  
  public function setCommonDataSource($commonDataSource)
  {
    $this->commonDataSource = $commonDataSource;
  }
  
  public function getCommonDataSource()
  {
    return $this->commonDataSource;
  }
  
  public function setHostAppDataSource(HostAppDataSourceMarkup $hostAppDataSource)
  {
    $this->hostAppDataSource = $hostAppDataSource;
  }
  
  public function getHostAppDataSource()
  {
    return $this->hostAppDataSource;
  }
}


class_alias(GoogleAppsCardV1PlatformDataSource::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1PlatformDataSource');
