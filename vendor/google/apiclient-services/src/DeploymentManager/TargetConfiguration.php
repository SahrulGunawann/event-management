<?php


namespace Google\Service\DeploymentManager;

class TargetConfiguration extends \Google\Collection
{
  protected $collection_key = 'imports';
  protected $configType = ConfigFile::class;
  protected $configDataType = '';
  protected $importsType = ImportFile::class;
  protected $importsDataType = 'array';

  
  public function setConfig(ConfigFile $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setImports($imports)
  {
    $this->imports = $imports;
  }
  
  public function getImports()
  {
    return $this->imports;
  }
}


class_alias(TargetConfiguration::class, 'Google_Service_DeploymentManager_TargetConfiguration');
