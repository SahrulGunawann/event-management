<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMessageInfo extends \Google\Model
{
  protected $messageType = AppsDynamiteMessage::class;
  protected $messageDataType = '';
  
  public $searcherMembershipState;

  
  public function setMessage(AppsDynamiteMessage $message)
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


class_alias(AppsDynamiteMessageInfo::class, 'Google_Service_CloudSearch_AppsDynamiteMessageInfo');
