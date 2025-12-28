<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1BuildApproval extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_APPROVED = 'APPROVED';
  
  public const STATE_REJECTED = 'REJECTED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  protected $configType = GoogleDevtoolsCloudbuildV1ApprovalConfig::class;
  protected $configDataType = '';
  protected $resultType = GoogleDevtoolsCloudbuildV1ApprovalResult::class;
  protected $resultDataType = '';
  
  public $state;

  
  public function setConfig(GoogleDevtoolsCloudbuildV1ApprovalConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setResult(GoogleDevtoolsCloudbuildV1ApprovalResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1BuildApproval::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1BuildApproval');
