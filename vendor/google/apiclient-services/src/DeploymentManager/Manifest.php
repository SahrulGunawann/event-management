<?php


namespace Google\Service\DeploymentManager;

class Manifest extends \Google\Collection
{
  protected $collection_key = 'imports';
  protected $configType = ConfigFile::class;
  protected $configDataType = '';
  
  public $expandedConfig;
  
  public $id;
  protected $importsType = ImportFile::class;
  protected $importsDataType = 'array';
  
  public $insertTime;
  
  public $layout;
  
  public $manifestSizeBytes;
  
  public $manifestSizeLimitBytes;
  
  public $name;
  
  public $selfLink;

  
  public function setConfig(ConfigFile $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setExpandedConfig($expandedConfig)
  {
    $this->expandedConfig = $expandedConfig;
  }
  
  public function getExpandedConfig()
  {
    return $this->expandedConfig;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImports($imports)
  {
    $this->imports = $imports;
  }
  
  public function getImports()
  {
    return $this->imports;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setLayout($layout)
  {
    $this->layout = $layout;
  }
  
  public function getLayout()
  {
    return $this->layout;
  }
  
  public function setManifestSizeBytes($manifestSizeBytes)
  {
    $this->manifestSizeBytes = $manifestSizeBytes;
  }
  
  public function getManifestSizeBytes()
  {
    return $this->manifestSizeBytes;
  }
  
  public function setManifestSizeLimitBytes($manifestSizeLimitBytes)
  {
    $this->manifestSizeLimitBytes = $manifestSizeLimitBytes;
  }
  
  public function getManifestSizeLimitBytes()
  {
    return $this->manifestSizeLimitBytes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
}


class_alias(Manifest::class, 'Google_Service_DeploymentManager_Manifest');
