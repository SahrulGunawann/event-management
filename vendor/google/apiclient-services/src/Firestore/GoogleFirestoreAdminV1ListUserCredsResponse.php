<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ListUserCredsResponse extends \Google\Collection
{
  protected $collection_key = 'userCreds';
  protected $userCredsType = GoogleFirestoreAdminV1UserCreds::class;
  protected $userCredsDataType = 'array';

  
  public function setUserCreds($userCreds)
  {
    $this->userCreds = $userCreds;
  }
  
  public function getUserCreds()
  {
    return $this->userCreds;
  }
}


class_alias(GoogleFirestoreAdminV1ListUserCredsResponse::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ListUserCredsResponse');
