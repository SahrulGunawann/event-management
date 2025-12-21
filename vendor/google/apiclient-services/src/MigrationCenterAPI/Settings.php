<?php


namespace Google\Service\MigrationCenterAPI;

class Settings extends \Google\Model
{
  
  public $disableCloudLogging;
  
  public $name;
  
  public $preferenceSet;

  
  public function setDisableCloudLogging($disableCloudLogging)
  {
    $this->disableCloudLogging = $disableCloudLogging;
  }
  
  public function getDisableCloudLogging()
  {
    return $this->disableCloudLogging;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreferenceSet($preferenceSet)
  {
    $this->preferenceSet = $preferenceSet;
  }
  
  public function getPreferenceSet()
  {
    return $this->preferenceSet;
  }
}


class_alias(Settings::class, 'Google_Service_MigrationCenterAPI_Settings');
