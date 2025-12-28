<?php


namespace Google\Service\BlockchainNodeEngine;

class EthereumDetails extends \Google\Model
{
  
  public const CONSENSUS_CLIENT_CONSENSUS_CLIENT_UNSPECIFIED = 'CONSENSUS_CLIENT_UNSPECIFIED';
  
  public const CONSENSUS_CLIENT_LIGHTHOUSE = 'LIGHTHOUSE';
  
  public const CONSENSUS_CLIENT_ERIGON_EMBEDDED_CONSENSUS_LAYER = 'ERIGON_EMBEDDED_CONSENSUS_LAYER';
  
  public const EXECUTION_CLIENT_EXECUTION_CLIENT_UNSPECIFIED = 'EXECUTION_CLIENT_UNSPECIFIED';
  
  public const EXECUTION_CLIENT_GETH = 'GETH';
  
  public const EXECUTION_CLIENT_ERIGON = 'ERIGON';
  
  public const NETWORK_NETWORK_UNSPECIFIED = 'NETWORK_UNSPECIFIED';
  
  public const NETWORK_MAINNET = 'MAINNET';
  
  public const NETWORK_TESTNET_GOERLI_PRATER = 'TESTNET_GOERLI_PRATER';
  
  public const NETWORK_TESTNET_SEPOLIA = 'TESTNET_SEPOLIA';
  
  public const NETWORK_TESTNET_HOLESKY = 'TESTNET_HOLESKY';
  
  public const NODE_TYPE_NODE_TYPE_UNSPECIFIED = 'NODE_TYPE_UNSPECIFIED';
  
  public const NODE_TYPE_LIGHT = 'LIGHT';
  
  public const NODE_TYPE_FULL = 'FULL';
  
  public const NODE_TYPE_ARCHIVE = 'ARCHIVE';
  protected $additionalEndpointsType = EthereumEndpoints::class;
  protected $additionalEndpointsDataType = '';
  
  public $apiEnableAdmin;
  
  public $apiEnableDebug;
  
  public $consensusClient;
  
  public $executionClient;
  protected $gethDetailsType = GethDetails::class;
  protected $gethDetailsDataType = '';
  
  public $network;
  
  public $nodeType;
  protected $validatorConfigType = ValidatorConfig::class;
  protected $validatorConfigDataType = '';

  
  public function setAdditionalEndpoints(EthereumEndpoints $additionalEndpoints)
  {
    $this->additionalEndpoints = $additionalEndpoints;
  }
  
  public function getAdditionalEndpoints()
  {
    return $this->additionalEndpoints;
  }
  
  public function setApiEnableAdmin($apiEnableAdmin)
  {
    $this->apiEnableAdmin = $apiEnableAdmin;
  }
  
  public function getApiEnableAdmin()
  {
    return $this->apiEnableAdmin;
  }
  
  public function setApiEnableDebug($apiEnableDebug)
  {
    $this->apiEnableDebug = $apiEnableDebug;
  }
  
  public function getApiEnableDebug()
  {
    return $this->apiEnableDebug;
  }
  
  public function setConsensusClient($consensusClient)
  {
    $this->consensusClient = $consensusClient;
  }
  
  public function getConsensusClient()
  {
    return $this->consensusClient;
  }
  
  public function setExecutionClient($executionClient)
  {
    $this->executionClient = $executionClient;
  }
  
  public function getExecutionClient()
  {
    return $this->executionClient;
  }
  
  public function setGethDetails(GethDetails $gethDetails)
  {
    $this->gethDetails = $gethDetails;
  }
  
  public function getGethDetails()
  {
    return $this->gethDetails;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setNodeType($nodeType)
  {
    $this->nodeType = $nodeType;
  }
  
  public function getNodeType()
  {
    return $this->nodeType;
  }
  
  public function setValidatorConfig(ValidatorConfig $validatorConfig)
  {
    $this->validatorConfig = $validatorConfig;
  }
  
  public function getValidatorConfig()
  {
    return $this->validatorConfig;
  }
}


class_alias(EthereumDetails::class, 'Google_Service_BlockchainNodeEngine_EthereumDetails');
