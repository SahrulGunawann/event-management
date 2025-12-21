<?php


namespace Google\Service\Classroom;

class ListGuardianInvitationsResponse extends \Google\Collection
{
  protected $collection_key = 'guardianInvitations';
  protected $guardianInvitationsType = GuardianInvitation::class;
  protected $guardianInvitationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setGuardianInvitations($guardianInvitations)
  {
    $this->guardianInvitations = $guardianInvitations;
  }
  
  public function getGuardianInvitations()
  {
    return $this->guardianInvitations;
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


class_alias(ListGuardianInvitationsResponse::class, 'Google_Service_Classroom_ListGuardianInvitationsResponse');
