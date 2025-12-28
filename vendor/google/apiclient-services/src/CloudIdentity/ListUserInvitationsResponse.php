<?php


namespace Google\Service\CloudIdentity;

class ListUserInvitationsResponse extends \Google\Collection
{
  protected $collection_key = 'userInvitations';
  
  public $nextPageToken;
  protected $userInvitationsType = UserInvitation::class;
  protected $userInvitationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUserInvitations($userInvitations)
  {
    $this->userInvitations = $userInvitations;
  }
  
  public function getUserInvitations()
  {
    return $this->userInvitations;
  }
}


class_alias(ListUserInvitationsResponse::class, 'Google_Service_CloudIdentity_ListUserInvitationsResponse');
