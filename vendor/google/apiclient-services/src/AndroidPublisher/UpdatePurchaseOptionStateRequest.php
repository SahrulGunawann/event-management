<?php


namespace Google\Service\AndroidPublisher;

class UpdatePurchaseOptionStateRequest extends \Google\Model
{
  protected $activatePurchaseOptionRequestType = ActivatePurchaseOptionRequest::class;
  protected $activatePurchaseOptionRequestDataType = '';
  protected $deactivatePurchaseOptionRequestType = DeactivatePurchaseOptionRequest::class;
  protected $deactivatePurchaseOptionRequestDataType = '';

  
  public function setActivatePurchaseOptionRequest(ActivatePurchaseOptionRequest $activatePurchaseOptionRequest)
  {
    $this->activatePurchaseOptionRequest = $activatePurchaseOptionRequest;
  }
  
  public function getActivatePurchaseOptionRequest()
  {
    return $this->activatePurchaseOptionRequest;
  }
  
  public function setDeactivatePurchaseOptionRequest(DeactivatePurchaseOptionRequest $deactivatePurchaseOptionRequest)
  {
    $this->deactivatePurchaseOptionRequest = $deactivatePurchaseOptionRequest;
  }
  
  public function getDeactivatePurchaseOptionRequest()
  {
    return $this->deactivatePurchaseOptionRequest;
  }
}


class_alias(UpdatePurchaseOptionStateRequest::class, 'Google_Service_AndroidPublisher_UpdatePurchaseOptionStateRequest');
