<?php


namespace Google\Service\ShoppingContent;

class LiasettingsListPosDataProvidersResponse extends \Google\Collection
{
  protected $collection_key = 'posDataProviders';
  
  public $kind;
  protected $posDataProvidersType = PosDataProviders::class;
  protected $posDataProvidersDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPosDataProviders($posDataProviders)
  {
    $this->posDataProviders = $posDataProviders;
  }
  
  public function getPosDataProviders()
  {
    return $this->posDataProviders;
  }
}


class_alias(LiasettingsListPosDataProvidersResponse::class, 'Google_Service_ShoppingContent_LiasettingsListPosDataProvidersResponse');
