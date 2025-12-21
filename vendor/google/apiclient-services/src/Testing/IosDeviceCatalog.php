<?php


namespace Google\Service\Testing;

class IosDeviceCatalog extends \Google\Collection
{
  protected $collection_key = 'xcodeVersions';
  protected $modelsType = IosModel::class;
  protected $modelsDataType = 'array';
  protected $runtimeConfigurationType = IosRuntimeConfiguration::class;
  protected $runtimeConfigurationDataType = '';
  protected $versionsType = IosVersion::class;
  protected $versionsDataType = 'array';
  protected $xcodeVersionsType = XcodeVersion::class;
  protected $xcodeVersionsDataType = 'array';

  
  public function setModels($models)
  {
    $this->models = $models;
  }
  
  public function getModels()
  {
    return $this->models;
  }
  
  public function setRuntimeConfiguration(IosRuntimeConfiguration $runtimeConfiguration)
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
  
  public function setXcodeVersions($xcodeVersions)
  {
    $this->xcodeVersions = $xcodeVersions;
  }
  
  public function getXcodeVersions()
  {
    return $this->xcodeVersions;
  }
}


class_alias(IosDeviceCatalog::class, 'Google_Service_Testing_IosDeviceCatalog');
