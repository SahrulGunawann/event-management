<?php


namespace Google\Service\CloudBuild;

class BuildApproval extends \Google\Model
{
  protected $configType = ApprovalConfig::class;
  protected $configDataType = '';
  protected $resultType = ApprovalResult::class;
  protected $resultDataType = '';
  
  public $state;

  
  public function setConfig(ApprovalConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setResult(ApprovalResult $result)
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


class_alias(BuildApproval::class, 'Google_Service_CloudBuild_BuildApproval');
