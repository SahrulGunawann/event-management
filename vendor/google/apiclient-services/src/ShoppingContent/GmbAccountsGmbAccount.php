<?php


namespace Google\Service\ShoppingContent;

class GmbAccountsGmbAccount extends \Google\Model
{
  
  public $email;
  
  public $listingCount;
  
  public $name;
  
  public $type;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setListingCount($listingCount)
  {
    $this->listingCount = $listingCount;
  }
  
  public function getListingCount()
  {
    return $this->listingCount;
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


class_alias(GmbAccountsGmbAccount::class, 'Google_Service_ShoppingContent_GmbAccountsGmbAccount');
