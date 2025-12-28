<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1GenerateUserSessionResponse extends \Google\Model
{
  protected $userSessionType = GoogleCloudPaymentsResellerSubscriptionV1UserSession::class;
  protected $userSessionDataType = '';

  
  public function setUserSession(GoogleCloudPaymentsResellerSubscriptionV1UserSession $userSession)
  {
    $this->userSession = $userSession;
  }
  
  public function getUserSession()
  {
    return $this->userSession;
  }
}


class_alias(GoogleCloudPaymentsResellerSubscriptionV1GenerateUserSessionResponse::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1GenerateUserSessionResponse');
