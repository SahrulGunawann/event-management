<?php


namespace Google\Service\MigrationCenterAPI;

class PostgreSqlDatabaseDeployment extends \Google\Collection
{
  protected $collection_key = 'settings';
  protected $propertiesType = PostgreSqlProperty::class;
  protected $propertiesDataType = 'array';
  protected $settingsType = PostgreSqlSetting::class;
  protected $settingsDataType = 'array';

  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setSettings($settings)
  {
    $this->settings = $settings;
  }
  
  public function getSettings()
  {
    return $this->settings;
  }
}


class_alias(PostgreSqlDatabaseDeployment::class, 'Google_Service_MigrationCenterAPI_PostgreSqlDatabaseDeployment');
