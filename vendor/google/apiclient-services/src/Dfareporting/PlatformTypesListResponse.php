<?php


namespace Google\Service\Dfareporting;

class PlatformTypesListResponse extends \Google\Collection
{
  protected $collection_key = 'platformTypes';
  
  public $kind;
  protected $platformTypesType = PlatformType::class;
  protected $platformTypesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPlatformTypes($platformTypes)
  {
    $this->platformTypes = $platformTypes;
  }
  
  public function getPlatformTypes()
  {
    return $this->platformTypes;
  }
}


class_alias(PlatformTypesListResponse::class, 'Google_Service_Dfareporting_PlatformTypesListResponse');
