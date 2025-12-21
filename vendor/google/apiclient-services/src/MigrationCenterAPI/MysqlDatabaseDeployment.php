<?php


namespace Google\Service\MigrationCenterAPI;

class MysqlDatabaseDeployment extends \Google\Collection
{
  protected $collection_key = 'variables';
  protected $pluginsType = MySqlPlugin::class;
  protected $pluginsDataType = 'array';
  protected $propertiesType = MySqlProperty::class;
  protected $propertiesDataType = 'array';
  
  public $resourceGroupsCount;
  protected $variablesType = MySqlVariable::class;
  protected $variablesDataType = 'array';

  
  public function setPlugins($plugins)
  {
    $this->plugins = $plugins;
  }
  
  public function getPlugins()
  {
    return $this->plugins;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setResourceGroupsCount($resourceGroupsCount)
  {
    $this->resourceGroupsCount = $resourceGroupsCount;
  }
  
  public function getResourceGroupsCount()
  {
    return $this->resourceGroupsCount;
  }
  
  public function setVariables($variables)
  {
    $this->variables = $variables;
  }
  
  public function getVariables()
  {
    return $this->variables;
  }
}


class_alias(MysqlDatabaseDeployment::class, 'Google_Service_MigrationCenterAPI_MysqlDatabaseDeployment');
