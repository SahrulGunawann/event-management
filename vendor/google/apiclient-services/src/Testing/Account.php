<?php


namespace Google\Service\Testing;

class Account extends \Google\Model
{
  protected $googleAutoType = GoogleAuto::class;
  protected $googleAutoDataType = '';

  
  public function setGoogleAuto(GoogleAuto $googleAuto)
  {
    $this->googleAuto = $googleAuto;
  }
  
  public function getGoogleAuto()
  {
    return $this->googleAuto;
  }
}


class_alias(Account::class, 'Google_Service_Testing_Account');
