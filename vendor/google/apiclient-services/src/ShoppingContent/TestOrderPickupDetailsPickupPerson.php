<?php


namespace Google\Service\ShoppingContent;

class TestOrderPickupDetailsPickupPerson extends \Google\Model
{
  
  public $name;
  
  public $phoneNumber;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
}


class_alias(TestOrderPickupDetailsPickupPerson::class, 'Google_Service_ShoppingContent_TestOrderPickupDetailsPickupPerson');
