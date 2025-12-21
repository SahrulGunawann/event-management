<?php


namespace Google\Service\BigLakeService;

class HiveTableOptions extends \Google\Model
{
  
  public $parameters;
  protected $storageDescriptorType = StorageDescriptor::class;
  protected $storageDescriptorDataType = '';
  
  public $tableType;

  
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
  
  public function setTableType($tableType)
  {
    $this->tableType = $tableType;
  }
  
  public function getTableType()
  {
    return $this->tableType;
  }
}


class_alias(HiveTableOptions::class, 'Google_Service_BigLakeService_HiveTableOptions');
