<?php


namespace Google\Service\Dfareporting;

class AccountUserProfilesListResponse extends \Google\Collection
{
  protected $collection_key = 'accountUserProfiles';
  protected $accountUserProfilesType = AccountUserProfile::class;
  protected $accountUserProfilesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setAccountUserProfiles($accountUserProfiles)
  {
    $this->accountUserProfiles = $accountUserProfiles;
  }
  
  public function getAccountUserProfiles()
  {
    return $this->accountUserProfiles;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(AccountUserProfilesListResponse::class, 'Google_Service_Dfareporting_AccountUserProfilesListResponse');
