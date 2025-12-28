<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1DataSourceConfig extends \Google\Model
{
  protected $platformDataSourceType = GoogleAppsCardV1PlatformDataSource::class;
  protected $platformDataSourceDataType = '';
  protected $remoteDataSourceType = GoogleAppsCardV1Action::class;
  protected $remoteDataSourceDataType = '';

  
  public function setPlatformDataSource(GoogleAppsCardV1PlatformDataSource $platformDataSource)
  {
    $this->platformDataSource = $platformDataSource;
  }
  
  public function getPlatformDataSource()
  {
    return $this->platformDataSource;
  }
  
  public function setRemoteDataSource(GoogleAppsCardV1Action $remoteDataSource)
  {
    $this->remoteDataSource = $remoteDataSource;
  }
  
  public function getRemoteDataSource()
  {
    return $this->remoteDataSource;
  }
}


class_alias(GoogleAppsCardV1DataSourceConfig::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1DataSourceConfig');
