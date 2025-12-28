<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3Dataset extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNINITIALIZED = 'UNINITIALIZED';
  
  public const STATE_INITIALIZING = 'INITIALIZING';
  
  public const STATE_INITIALIZED = 'INITIALIZED';
  protected $documentWarehouseConfigType = GoogleCloudDocumentaiV1beta3DatasetDocumentWarehouseConfig::class;
  protected $documentWarehouseConfigDataType = '';
  protected $gcsManagedConfigType = GoogleCloudDocumentaiV1beta3DatasetGCSManagedConfig::class;
  protected $gcsManagedConfigDataType = '';
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $spannerIndexingConfigType = GoogleCloudDocumentaiV1beta3DatasetSpannerIndexingConfig::class;
  protected $spannerIndexingConfigDataType = '';
  
  public $state;
  protected $unmanagedDatasetConfigType = GoogleCloudDocumentaiV1beta3DatasetUnmanagedDatasetConfig::class;
  protected $unmanagedDatasetConfigDataType = '';

  
  public function setDocumentWarehouseConfig(GoogleCloudDocumentaiV1beta3DatasetDocumentWarehouseConfig $documentWarehouseConfig)
  {
    $this->documentWarehouseConfig = $documentWarehouseConfig;
  }
  
  public function getDocumentWarehouseConfig()
  {
    return $this->documentWarehouseConfig;
  }
  
  public function setGcsManagedConfig(GoogleCloudDocumentaiV1beta3DatasetGCSManagedConfig $gcsManagedConfig)
  {
    $this->gcsManagedConfig = $gcsManagedConfig;
  }
  
  public function getGcsManagedConfig()
  {
    return $this->gcsManagedConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSpannerIndexingConfig(GoogleCloudDocumentaiV1beta3DatasetSpannerIndexingConfig $spannerIndexingConfig)
  {
    $this->spannerIndexingConfig = $spannerIndexingConfig;
  }
  
  public function getSpannerIndexingConfig()
  {
    return $this->spannerIndexingConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUnmanagedDatasetConfig(GoogleCloudDocumentaiV1beta3DatasetUnmanagedDatasetConfig $unmanagedDatasetConfig)
  {
    $this->unmanagedDatasetConfig = $unmanagedDatasetConfig;
  }
  
  public function getUnmanagedDatasetConfig()
  {
    return $this->unmanagedDatasetConfig;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3Dataset::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3Dataset');
