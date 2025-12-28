<?php


namespace Google\Service\Bigquery;

class ExternalCatalogTableOptions extends \Google\Model
{
  
  public $connectionId;
  
  public $parameters;
  protected $storageDescriptorType = StorageDescriptor::class;
  protected $storageDescriptorDataType = '';

  
  public function setConnectionId($connectionId)
  {
    $this->connectionId = $connectionId;
  }
  
  public function getConnectionId()
  {
    return $this->connectionId;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setStorageDescriptor(StorageDescriptor $storageDescriptor)
  {
    $this->storageDescriptor = $storageDescriptor;
  }
  
  public function getStorageDescriptor()
  {
    return $this->storageDescriptor;
  }
}


class_alias(ExternalCatalogTableOptions::class, 'Google_Service_Bigquery_ExternalCatalogTableOptions');
