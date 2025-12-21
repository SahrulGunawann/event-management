<?php


namespace Google\Service\MigrationCenterAPI;

class MachinePreferences extends \Google\Collection
{
  protected $collection_key = 'allowedMachineSeries';
  protected $allowedMachineSeriesType = MachineSeries::class;
  protected $allowedMachineSeriesDataType = 'array';

  
  public function setAllowedMachineSeries($allowedMachineSeries)
  {
    $this->allowedMachineSeries = $allowedMachineSeries;
  }
  
  public function getAllowedMachineSeries()
  {
    return $this->allowedMachineSeries;
  }
}


class_alias(MachinePreferences::class, 'Google_Service_MigrationCenterAPI_MachinePreferences');
