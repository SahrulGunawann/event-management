<?php


namespace Google\Service\MyBusinessAccountManagement;

class ListInvitationsResponse extends \Google\Collection
{
  protected $collection_key = 'invitations';
  protected $invitationsType = Invitation::class;
  protected $invitationsDataType = 'array';

  
  public function setInvitations($invitations)
  {
    $this->invitations = $invitations;
  }
  
  public function getInvitations()
  {
    return $this->invitations;
  }
}


class_alias(ListInvitationsResponse::class, 'Google_Service_MyBusinessAccountManagement_ListInvitationsResponse');
