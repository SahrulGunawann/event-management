<?php


namespace Google\Service\AdSensePlatform;

class LookupAccountResponse extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(LookupAccountResponse::class, 'Google_Service_AdSensePlatform_LookupAccountResponse');
