<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1FlowHookConfig extends \Google\Model
{
  
  public $continueOnError;
  
  public $name;
  
  public $sharedFlowName;

  
  public function setContinueOnError($continueOnError)
  {
    $this->continueOnError = $continueOnError;
  }
  
  public function getContinueOnError()
  {
    return $this->continueOnError;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSharedFlowName($sharedFlowName)
  {
    $this->sharedFlowName = $sharedFlowName;
  }
  
  public function getSharedFlowName()
  {
    return $this->sharedFlowName;
  }
}


class_alias(GoogleCloudApigeeV1FlowHookConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1FlowHookConfig');
