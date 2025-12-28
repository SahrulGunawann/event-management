<?php


namespace Google\Service\AdExchangeBuyer;

class ContactInformation extends \Google\Model
{
  public $email;
  public $name;

  public function setEmail($email)
  {
    $this->email = $email;
  }
  public function getEmail()
  {
    return $this->email;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ContactInformation::class, 'Google_Service_AdExchangeBuyer_ContactInformation');
