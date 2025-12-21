<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1RoutineSpecArgument extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_IN = 'IN';
  
  public const MODE_OUT = 'OUT';
  
  public const MODE_INOUT = 'INOUT';
  
  public $mode;
  
  public $name;
  
  public $type;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDatacatalogV1RoutineSpecArgument::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1RoutineSpecArgument');
