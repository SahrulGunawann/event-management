<?php


namespace Google\Service\AndroidPublisher;

class UpdateOneTimeProductOfferStateRequest extends \Google\Model
{
  protected $activateOneTimeProductOfferRequestType = ActivateOneTimeProductOfferRequest::class;
  protected $activateOneTimeProductOfferRequestDataType = '';
  protected $cancelOneTimeProductOfferRequestType = CancelOneTimeProductOfferRequest::class;
  protected $cancelOneTimeProductOfferRequestDataType = '';
  protected $deactivateOneTimeProductOfferRequestType = DeactivateOneTimeProductOfferRequest::class;
  protected $deactivateOneTimeProductOfferRequestDataType = '';

  
  public function setActivateOneTimeProductOfferRequest(ActivateOneTimeProductOfferRequest $activateOneTimeProductOfferRequest)
  {
    $this->activateOneTimeProductOfferRequest = $activateOneTimeProductOfferRequest;
  }
  
  public function getActivateOneTimeProductOfferRequest()
  {
    return $this->activateOneTimeProductOfferRequest;
  }
  
  public function setCancelOneTimeProductOfferRequest(CancelOneTimeProductOfferRequest $cancelOneTimeProductOfferRequest)
  {
    $this->cancelOneTimeProductOfferRequest = $cancelOneTimeProductOfferRequest;
  }
  
  public function getCancelOneTimeProductOfferRequest()
  {
    return $this->cancelOneTimeProductOfferRequest;
  }
  
  public function setDeactivateOneTimeProductOfferRequest(DeactivateOneTimeProductOfferRequest $deactivateOneTimeProductOfferRequest)
  {
    $this->deactivateOneTimeProductOfferRequest = $deactivateOneTimeProductOfferRequest;
  }
  
  public function getDeactivateOneTimeProductOfferRequest()
  {
    return $this->deactivateOneTimeProductOfferRequest;
  }
}


class_alias(UpdateOneTimeProductOfferStateRequest::class, 'Google_Service_AndroidPublisher_UpdateOneTimeProductOfferStateRequest');
