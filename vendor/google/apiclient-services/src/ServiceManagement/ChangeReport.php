<?php


namespace Google\Service\ServiceManagement;

class ChangeReport extends \Google\Collection
{
  protected $collection_key = 'configChanges';
  protected $configChangesType = ConfigChange::class;
  protected $configChangesDataType = 'array';

  
  public function setConfigChanges($configChanges)
  {
    $this->configChanges = $configChanges;
  }
  
  public function getConfigChanges()
  {
    return $this->configChanges;
  }
}


class_alias(ChangeReport::class, 'Google_Service_ServiceManagement_ChangeReport');
