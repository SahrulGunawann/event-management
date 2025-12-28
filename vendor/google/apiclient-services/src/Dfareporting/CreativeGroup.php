<?php


namespace Google\Service\Dfareporting;

class CreativeGroup extends \Google\Model
{
  
  public $accountId;
  
  public $advertiserId;
  protected $advertiserIdDimensionValueType = DimensionValue::class;
  protected $advertiserIdDimensionValueDataType = '';
  
  public $groupNumber;
  
  public $id;
  
  public $kind;
  
  public $name;
  
  public $subaccountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setAdvertiserIdDimensionValue(DimensionValue $advertiserIdDimensionValue)
  {
    $this->advertiserIdDimensionValue = $advertiserIdDimensionValue;
  }
  
  public function getAdvertiserIdDimensionValue()
  {
    return $this->advertiserIdDimensionValue;
  }
  
  public function setGroupNumber($groupNumber)
  {
    $this->groupNumber = $groupNumber;
  }
  
  public function getGroupNumber()
  {
    return $this->groupNumber;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubaccountId($subaccountId)
  {
    $this->subaccountId = $subaccountId;
  }
  
  public function getSubaccountId()
  {
    return $this->subaccountId;
  }
}


class_alias(CreativeGroup::class, 'Google_Service_Dfareporting_CreativeGroup');
