<?php


namespace Google\Service\Walletobjects;

class SmartTap extends \Google\Collection
{
  protected $collection_key = 'infos';
  
  public $id;
  protected $infosType = IssuerToUserInfo::class;
  protected $infosDataType = 'array';
  
  public $kind;
  
  public $merchantId;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInfos($infos)
  {
    $this->infos = $infos;
  }
  
  public function getInfos()
  {
    return $this->infos;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
}


class_alias(SmartTap::class, 'Google_Service_Walletobjects_SmartTap');
