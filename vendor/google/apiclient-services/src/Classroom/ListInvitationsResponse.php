<?php


namespace Google\Service\Classroom;

class ListInvitationsResponse extends \Google\Collection
{
  protected $collection_key = 'invitations';
  protected $invitationsType = Invitation::class;
  protected $invitationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInvitations($invitations)
  {
    $this->invitations = $invitations;
  }
  
  public function getInvitations()
  {
    return $this->invitations;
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


class_alias(ListInvitationsResponse::class, 'Google_Service_Classroom_ListInvitationsResponse');
