<?php


namespace Google\Service\AndroidPublisher;

class UpdateBasePlanStateRequest extends \Google\Model
{
  protected $activateBasePlanRequestType = ActivateBasePlanRequest::class;
  protected $activateBasePlanRequestDataType = '';
  protected $deactivateBasePlanRequestType = DeactivateBasePlanRequest::class;
  protected $deactivateBasePlanRequestDataType = '';

  
  public function setActivateBasePlanRequest(ActivateBasePlanRequest $activateBasePlanRequest)
  {
    $this->activateBasePlanRequest = $activateBasePlanRequest;
  }
  
  public function getActivateBasePlanRequest()
  {
    return $this->activateBasePlanRequest;
  }
  
  public function setDeactivateBasePlanRequest(DeactivateBasePlanRequest $deactivateBasePlanRequest)
  {
    $this->deactivateBasePlanRequest = $deactivateBasePlanRequest;
  }
  
  public function getDeactivateBasePlanRequest()
  {
    return $this->deactivateBasePlanRequest;
  }
}


class_alias(UpdateBasePlanStateRequest::class, 'Google_Service_AndroidPublisher_UpdateBasePlanStateRequest');
