<?php


namespace Google\Service\Directory;

class UserGender extends \Google\Model
{
  
  public $addressMeAs;
  
  public $customGender;
  
  public $type;

  
  public function setAddressMeAs($addressMeAs)
  {
    $this->addressMeAs = $addressMeAs;
  }
  
  public function getAddressMeAs()
  {
    return $this->addressMeAs;
  }
  
  public function setCustomGender($customGender)
  {
    $this->customGender = $customGender;
  }
  
  public function getCustomGender()
  {
    return $this->customGender;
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


class_alias(UserGender::class, 'Google_Service_Directory_UserGender');
