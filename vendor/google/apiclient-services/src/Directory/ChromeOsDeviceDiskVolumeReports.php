<?php


namespace Google\Service\Directory;

class ChromeOsDeviceDiskVolumeReports extends \Google\Collection
{
  protected $collection_key = 'volumeInfo';
  protected $volumeInfoType = ChromeOsDeviceDiskVolumeReportsVolumeInfo::class;
  protected $volumeInfoDataType = 'array';

  
  public function setVolumeInfo($volumeInfo)
  {
    $this->volumeInfo = $volumeInfo;
  }
  
  public function getVolumeInfo()
  {
    return $this->volumeInfo;
  }
}


class_alias(ChromeOsDeviceDiskVolumeReports::class, 'Google_Service_Directory_ChromeOsDeviceDiskVolumeReports');
