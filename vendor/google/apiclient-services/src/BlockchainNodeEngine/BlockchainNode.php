<?php


namespace Google\Service\BlockchainNodeEngine;

class BlockchainNode extends \Google\Model
{
  
  public const BLOCKCHAIN_TYPE_BLOCKCHAIN_TYPE_UNSPECIFIED = 'BLOCKCHAIN_TYPE_UNSPECIFIED';
  
  public const BLOCKCHAIN_TYPE_ETHEREUM = 'ETHEREUM';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_REPAIRING = 'REPAIRING';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_SYNCING = 'SYNCING';
  
  public $blockchainType;
  protected $connectionInfoType = ConnectionInfo::class;
  protected $connectionInfoDataType = '';
  
  public $createTime;
  protected $ethereumDetailsType = EthereumDetails::class;
  protected $ethereumDetailsDataType = '';
  
  public $labels;
  
  public $name;
  
  public $privateServiceConnectEnabled;
  
  public $state;
  
  public $updateTime;

  
  public function setBlockchainType($blockchainType)
  {
    $this->blockchainType = $blockchainType;
  }
  
  public function getBlockchainType()
  {
    return $this->blockchainType;
  }
  
  public function setConnectionInfo(ConnectionInfo $connectionInfo)
  {
    $this->connectionInfo = $connectionInfo;
  }
  
  public function getConnectionInfo()
  {
    return $this->connectionInfo;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setEthereumDetails(EthereumDetails $ethereumDetails)
  {
    $this->ethereumDetails = $ethereumDetails;
  }
  
  public function getEthereumDetails()
  {
    return $this->ethereumDetails;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateServiceConnectEnabled($privateServiceConnectEnabled)
  {
    $this->privateServiceConnectEnabled = $privateServiceConnectEnabled;
  }
  
  public function getPrivateServiceConnectEnabled()
  {
    return $this->privateServiceConnectEnabled;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(BlockchainNode::class, 'Google_Service_BlockchainNodeEngine_BlockchainNode');
