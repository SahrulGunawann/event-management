<?php


namespace Google\Service\PaymentsResellerSubscription;

class GenerateUserSessionResponse extends \Google\Model
{
  protected $userSessionType = UserSession::class;
  protected $userSessionDataType = '';

  
  public function setUserSession(UserSession $userSession)
  {
    $this->userSession = $userSession;
  }
  
  public function getUserSession()
  {
    return $this->userSession;
  }
}


class_alias(GenerateUserSessionResponse::class, 'Google_Service_PaymentsResellerSubscription_GenerateUserSessionResponse');
