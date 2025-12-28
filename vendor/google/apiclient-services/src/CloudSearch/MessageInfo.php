<?php


namespace Google\Service\CloudSearch;

class MessageInfo extends \Google\Model
{
  
  public $authorUserType;
  protected $messageType = Message::class;
  protected $messageDataType = '';
  
  public $searcherMembershipState;

  
  public function setAuthorUserType($authorUserType)
  {
    $this->authorUserType = $authorUserType;
  }
  
  public function getAuthorUserType()
  {
    return $this->authorUserType;
  }
  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setSearcherMembershipState($searcherMembershipState)
  {
    $this->searcherMembershipState = $searcherMembershipState;
  }
  
  public function getSearcherMembershipState()
  {
    return $this->searcherMembershipState;
  }
}


class_alias(MessageInfo::class, 'Google_Service_CloudSearch_MessageInfo');
