<?php


namespace Google\Service\AdExchangeBuyerII;

class ListClientUserInvitationsResponse extends \Google\Collection
{
  protected $collection_key = 'invitations';
  protected $invitationsType = ClientUserInvitation::class;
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


class_alias(ListClientUserInvitationsResponse::class, 'Google_Service_AdExchangeBuyerII_ListClientUserInvitationsResponse');
