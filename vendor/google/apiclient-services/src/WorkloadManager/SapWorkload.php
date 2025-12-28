<?php


namespace Google\Service\WorkloadManager;

class SapWorkload extends \Google\Collection
{
  
  public const ARCHITECTURE_ARCHITECTURE_UNSPECIFIED = 'ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_INVALID = 'INVALID';
  
  public const ARCHITECTURE_CENTRALIZED = 'CENTRALIZED';
  
  public const ARCHITECTURE_DISTRIBUTED = 'DISTRIBUTED';
  
  public const ARCHITECTURE_DISTRIBUTED_HA = 'DISTRIBUTED_HA';
  
  public const ARCHITECTURE_STANDALONE_DATABASE = 'STANDALONE_DATABASE';
  
  public const ARCHITECTURE_STANDALONE_DATABASE_HA = 'STANDALONE_DATABASE_HA';
  protected $collection_key = 'products';
  protected $applicationType = SapComponent::class;
  protected $applicationDataType = '';
  
  public $architecture;
  protected $databaseType = SapComponent::class;
  protected $databaseDataType = '';
  
  public $metadata;
  protected $productsType = Product::class;
  protected $productsDataType = 'array';

  
  public function setApplication(SapComponent $application)
  {
    $this->application = $application;
  }
  
  public function getApplication()
  {
    return $this->application;
  }
  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setDatabase(SapComponent $database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
}


class_alias(SapWorkload::class, 'Google_Service_WorkloadManager_SapWorkload');
