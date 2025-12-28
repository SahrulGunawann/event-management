<?php


namespace Google\Service\Bigquery;

class ForeignTypeInfo extends \Google\Model
{
  
  public const TYPE_SYSTEM_TYPE_SYSTEM_UNSPECIFIED = 'TYPE_SYSTEM_UNSPECIFIED';
  
  public const TYPE_SYSTEM_HIVE = 'HIVE';
  
  public $typeSystem;

  
  public function setTypeSystem($typeSystem)
  {
    $this->typeSystem = $typeSystem;
  }
  
  public function getTypeSystem()
  {
    return $this->typeSystem;
  }
}


class_alias(ForeignTypeInfo::class, 'Google_Service_Bigquery_ForeignTypeInfo');
