<?php


namespace Google\Service\Testing;

class AndroidDeviceCatalog extends \Google\Collection
{
  protected $collection_key = 'versions';
  protected $modelsType = AndroidModel::class;
  protected $modelsDataType = 'array';
  protected $runtimeConfigurationType = AndroidRuntimeConfiguration::class;
  protected $runtimeConfigurationDataType = '';
  protected $versionsType = AndroidVersion::class;
  protected $versionsDataType = 'array';

  
  public function setModels($models)
  {
    $this->models = $models;
  }
  
  public function getModels()
  {
    return $this->models;
  }
  
  public function setRuntimeConfiguration(AndroidRuntimeConfiguration $runtimeConfiguration)
  {
    $this->runtimeConfiguration = $runtimeConfiguration;
  }
  
  public function getRuntimeConfiguration()
  {
    return $this->runtimeConfiguration;
  }
  
  public function setVersions($versions)
  {
    $this->versions = $versions;
  }
  
  public function getVersions()
  {
    return $this->versions;
  }
}


class_alias(AndroidDeviceCatalog::class, 'Google_Service_Testing_AndroidDeviceCatalog');
