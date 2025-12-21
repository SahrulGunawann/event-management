<?php


namespace Google\Service\Compute;

class NetworkPeeringConnectionStatus extends \Google\Model
{
  
  public const UPDATE_STRATEGY_CONSENSUS = 'CONSENSUS';
  
  public const UPDATE_STRATEGY_INDEPENDENT = 'INDEPENDENT';
  
  public const UPDATE_STRATEGY_UNSPECIFIED = 'UNSPECIFIED';
  protected $consensusStateType = NetworkPeeringConnectionStatusConsensusState::class;
  protected $consensusStateDataType = '';
  protected $trafficConfigurationType = NetworkPeeringConnectionStatusTrafficConfiguration::class;
  protected $trafficConfigurationDataType = '';
  
  public $updateStrategy;

  
  public function setConsensusState(NetworkPeeringConnectionStatusConsensusState $consensusState)
  {
    $this->consensusState = $consensusState;
  }
  
  public function getConsensusState()
  {
    return $this->consensusState;
  }
  
  public function setTrafficConfiguration(NetworkPeeringConnectionStatusTrafficConfiguration $trafficConfiguration)
  {
    $this->trafficConfiguration = $trafficConfiguration;
  }
  
  public function getTrafficConfiguration()
  {
    return $this->trafficConfiguration;
  }
  
  public function setUpdateStrategy($updateStrategy)
  {
    $this->updateStrategy = $updateStrategy;
  }
  
  public function getUpdateStrategy()
  {
    return $this->updateStrategy;
  }
}


class_alias(NetworkPeeringConnectionStatus::class, 'Google_Service_Compute_NetworkPeeringConnectionStatus');
