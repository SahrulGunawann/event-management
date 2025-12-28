<?php


namespace Google\Service\Analytics;

class AccountTicket extends \Google\Model
{
  protected $accountType = Account::class;
  protected $accountDataType = '';
  
  public $id;
  
  public $kind;
  protected $profileType = Profile::class;
  protected $profileDataType = '';
  
  public $redirectUri;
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
  
  public function setProfile(Profile $profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setRedirectUri($redirectUri)
  {
    $this->redirectUri = $redirectUri;
  }
  
  public function getRedirectUri()
  {
    return $this->redirectUri;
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


class_alias(AccountTicket::class, 'Google_Service_Analytics_AccountTicket');
