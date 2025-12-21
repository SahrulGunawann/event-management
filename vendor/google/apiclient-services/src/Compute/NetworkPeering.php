<?php


namespace Google\Service\Compute;

class NetworkPeering extends \Google\Model
{
  
  public const STACK_TYPE_IPV4_IPV6 = 'IPV4_IPV6';
  
  public const STACK_TYPE_IPV4_ONLY = 'IPV4_ONLY';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const UPDATE_STRATEGY_CONSENSUS = 'CONSENSUS';
  
  public const UPDATE_STRATEGY_INDEPENDENT = 'INDEPENDENT';
  
  public const UPDATE_STRATEGY_UNSPECIFIED = 'UNSPECIFIED';
  
  public $autoCreateRoutes;
  protected $connectionStatusType = NetworkPeeringConnectionStatus::class;
  protected $connectionStatusDataType = '';
  
  public $exchangeSubnetRoutes;
  
  public $exportCustomRoutes;
  
  public $exportSubnetRoutesWithPublicIp;
  
  public $importCustomRoutes;
  
  public $importSubnetRoutesWithPublicIp;
  
  public $name;
  
  public $network;
  
  public $peerMtu;
  
  public $stackType;
  
  public $state;
  
  public $stateDetails;
  
  public $updateStrategy;

  
  public function setAutoCreateRoutes($autoCreateRoutes)
  {
    $this->autoCreateRoutes = $autoCreateRoutes;
  }
  
  public function getAutoCreateRoutes()
  {
    return $this->autoCreateRoutes;
  }
  
  public function setConnectionStatus(NetworkPeeringConnectionStatus $connectionStatus)
  {
    $this->connectionStatus = $connectionStatus;
  }
  
  public function getConnectionStatus()
  {
    return $this->connectionStatus;
  }
  
  public function setExchangeSubnetRoutes($exchangeSubnetRoutes)
  {
    $this->exchangeSubnetRoutes = $exchangeSubnetRoutes;
  }
  
  public function getExchangeSubnetRoutes()
  {
    return $this->exchangeSubnetRoutes;
  }
  
  public function setExportCustomRoutes($exportCustomRoutes)
  {
    $this->exportCustomRoutes = $exportCustomRoutes;
  }
  
  public function getExportCustomRoutes()
  {
    return $this->exportCustomRoutes;
  }
  
  public function setExportSubnetRoutesWithPublicIp($exportSubnetRoutesWithPublicIp)
  {
    $this->exportSubnetRoutesWithPublicIp = $exportSubnetRoutesWithPublicIp;
  }
  
  public function getExportSubnetRoutesWithPublicIp()
  {
    return $this->exportSubnetRoutesWithPublicIp;
  }
  
  public function setImportCustomRoutes($importCustomRoutes)
  {
    $this->importCustomRoutes = $importCustomRoutes;
  }
  
  public function getImportCustomRoutes()
  {
    return $this->importCustomRoutes;
  }
  
  public function setImportSubnetRoutesWithPublicIp($importSubnetRoutesWithPublicIp)
  {
    $this->importSubnetRoutesWithPublicIp = $importSubnetRoutesWithPublicIp;
  }
  
  public function getImportSubnetRoutesWithPublicIp()
  {
    return $this->importSubnetRoutesWithPublicIp;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPeerMtu($peerMtu)
  {
    $this->peerMtu = $peerMtu;
  }
  
  public function getPeerMtu()
  {
    return $this->peerMtu;
  }
  
  public function setStackType($stackType)
  {
    $this->stackType = $stackType;
  }
  
  public function getStackType()
  {
    return $this->stackType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDetails($stateDetails)
  {
    $this->stateDetails = $stateDetails;
  }
  
  public function getStateDetails()
  {
    return $this->stateDetails;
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


class_alias(NetworkPeering::class, 'Google_Service_Compute_NetworkPeering');
