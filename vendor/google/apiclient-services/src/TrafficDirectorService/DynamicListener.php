<?php


namespace Google\Service\TrafficDirectorService;

class DynamicListener extends \Google\Model
{
  
  public const CLIENT_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const CLIENT_STATUS_REQUESTED = 'REQUESTED';
  
  public const CLIENT_STATUS_DOES_NOT_EXIST = 'DOES_NOT_EXIST';
  
  public const CLIENT_STATUS_ACKED = 'ACKED';
  
  public const CLIENT_STATUS_NACKED = 'NACKED';
  
  public const CLIENT_STATUS_RECEIVED_ERROR = 'RECEIVED_ERROR';
  
  public const CLIENT_STATUS_TIMEOUT = 'TIMEOUT';
  protected $activeStateType = DynamicListenerState::class;
  protected $activeStateDataType = '';
  
  public $clientStatus;
  protected $drainingStateType = DynamicListenerState::class;
  protected $drainingStateDataType = '';
  protected $errorStateType = UpdateFailureState::class;
  protected $errorStateDataType = '';
  
  public $name;
  protected $warmingStateType = DynamicListenerState::class;
  protected $warmingStateDataType = '';

  
  public function setActiveState(DynamicListenerState $activeState)
  {
    $this->activeState = $activeState;
  }
  
  public function getActiveState()
  {
    return $this->activeState;
  }
  
  public function setClientStatus($clientStatus)
  {
    $this->clientStatus = $clientStatus;
  }
  
  public function getClientStatus()
  {
    return $this->clientStatus;
  }
  
  public function setDrainingState(DynamicListenerState $drainingState)
  {
    $this->drainingState = $drainingState;
  }
  
  public function getDrainingState()
  {
    return $this->drainingState;
  }
  
  public function setErrorState(UpdateFailureState $errorState)
  {
    $this->errorState = $errorState;
  }
  
  public function getErrorState()
  {
    return $this->errorState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setWarmingState(DynamicListenerState $warmingState)
  {
    $this->warmingState = $warmingState;
  }
  
  public function getWarmingState()
  {
    return $this->warmingState;
  }
}


class_alias(DynamicListener::class, 'Google_Service_TrafficDirectorService_DynamicListener');
