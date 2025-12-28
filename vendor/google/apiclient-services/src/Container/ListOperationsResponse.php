<?php


namespace Google\Service\Container;

class ListOperationsResponse extends \Google\Collection
{
  protected $collection_key = 'operations';
  
  public $missingZones;
  protected $operationsType = Operation::class;
  protected $operationsDataType = 'array';

  
  public function setMissingZones($missingZones)
  {
    $this->missingZones = $missingZones;
  }
  
  public function getMissingZones()
  {
    return $this->missingZones;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
}


class_alias(ListOperationsResponse::class, 'Google_Service_Container_ListOperationsResponse');
