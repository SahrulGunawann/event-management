<?php


namespace Google\Service\Analytics;

class EntityUserLinkEntity extends \Google\Model
{
  protected $accountRefType = AccountRef::class;
  protected $accountRefDataType = '';
  protected $profileRefType = ProfileRef::class;
  protected $profileRefDataType = '';
  protected $webPropertyRefType = WebPropertyRef::class;
  protected $webPropertyRefDataType = '';

  
  public function setAccountRef(AccountRef $accountRef)
  {
    $this->accountRef = $accountRef;
  }
  
  public function getAccountRef()
  {
    return $this->accountRef;
  }
  
  public function setProfileRef(ProfileRef $profileRef)
  {
    $this->profileRef = $profileRef;
  }
  
  public function getProfileRef()
  {
    return $this->profileRef;
  }
  
  public function setWebPropertyRef(WebPropertyRef $webPropertyRef)
  {
    $this->webPropertyRef = $webPropertyRef;
  }
  
  public function getWebPropertyRef()
  {
    return $this->webPropertyRef;
  }
}


class_alias(EntityUserLinkEntity::class, 'Google_Service_Analytics_EntityUserLinkEntity');
