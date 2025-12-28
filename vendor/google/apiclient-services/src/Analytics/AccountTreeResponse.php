<?php


namespace Google\Service\Analytics;

class AccountTreeResponse extends \Google\Model
{
  protected $accountType = Account::class;
  protected $accountDataType = '';
  
  public $kind;
  protected $profileType = Profile::class;
  protected $profileDataType = '';
  protected $webpropertyType = Webproperty::class;
  protected $webpropertyDataType = '';

  
  public function setAccount(Account $account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProfile(Profile $profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setWebproperty(Webproperty $webproperty)
  {
    $this->webproperty = $webproperty;
  }
  
  public function getWebproperty()
  {
    return $this->webproperty;
  }
}


class_alias(AccountTreeResponse::class, 'Google_Service_Analytics_AccountTreeResponse');
