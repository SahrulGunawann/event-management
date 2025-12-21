<?php


namespace Google\Service\Dfareporting;

class MobileCarriersListResponse extends \Google\Collection
{
  protected $collection_key = 'mobileCarriers';
  
  public $kind;
  protected $mobileCarriersType = MobileCarrier::class;
  protected $mobileCarriersDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMobileCarriers($mobileCarriers)
  {
    $this->mobileCarriers = $mobileCarriers;
  }
  
  public function getMobileCarriers()
  {
    return $this->mobileCarriers;
  }
}


class_alias(MobileCarriersListResponse::class, 'Google_Service_Dfareporting_MobileCarriersListResponse');
