<?php


namespace Google\Service\Directory;

class BatchChangeChromeOsDeviceStatusResponse extends \Google\Collection
{
  protected $collection_key = 'changeChromeOsDeviceStatusResults';
  protected $changeChromeOsDeviceStatusResultsType = ChangeChromeOsDeviceStatusResult::class;
  protected $changeChromeOsDeviceStatusResultsDataType = 'array';

  
  public function setChangeChromeOsDeviceStatusResults($changeChromeOsDeviceStatusResults)
  {
    $this->changeChromeOsDeviceStatusResults = $changeChromeOsDeviceStatusResults;
  }
  
  public function getChangeChromeOsDeviceStatusResults()
  {
    return $this->changeChromeOsDeviceStatusResults;
  }
}


class_alias(BatchChangeChromeOsDeviceStatusResponse::class, 'Google_Service_Directory_BatchChangeChromeOsDeviceStatusResponse');
