<?php


namespace Google\Service\Walletobjects;

class EventVenue extends \Google\Model
{
  protected $addressType = LocalizedString::class;
  protected $addressDataType = '';
  
  public $kind;
  protected $nameType = LocalizedString::class;
  protected $nameDataType = '';

  
  public function setAddress(LocalizedString $address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName(LocalizedString $name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(EventVenue::class, 'Google_Service_Walletobjects_EventVenue');
