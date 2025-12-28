<?php


namespace Google\Service\AndroidPublisher;

class UpdateSubscriptionOfferStateRequest extends \Google\Model
{
  protected $activateSubscriptionOfferRequestType = ActivateSubscriptionOfferRequest::class;
  protected $activateSubscriptionOfferRequestDataType = '';
  protected $deactivateSubscriptionOfferRequestType = DeactivateSubscriptionOfferRequest::class;
  protected $deactivateSubscriptionOfferRequestDataType = '';

  
  public function setActivateSubscriptionOfferRequest(ActivateSubscriptionOfferRequest $activateSubscriptionOfferRequest)
  {
    $this->activateSubscriptionOfferRequest = $activateSubscriptionOfferRequest;
  }
  
  public function getActivateSubscriptionOfferRequest()
  {
    return $this->activateSubscriptionOfferRequest;
  }
  
  public function setDeactivateSubscriptionOfferRequest(DeactivateSubscriptionOfferRequest $deactivateSubscriptionOfferRequest)
  {
    $this->deactivateSubscriptionOfferRequest = $deactivateSubscriptionOfferRequest;
  }
  
  public function getDeactivateSubscriptionOfferRequest()
  {
    return $this->deactivateSubscriptionOfferRequest;
  }
}


class_alias(UpdateSubscriptionOfferStateRequest::class, 'Google_Service_AndroidPublisher_UpdateSubscriptionOfferStateRequest');
