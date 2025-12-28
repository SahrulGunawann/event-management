<?php


namespace Google\Service\CloudSearch;

class Trigger extends \Google\Model
{
  
  public $actionType;
  
  public $batchTimeUs;
  
  public $dispatchId;
  
  public $dispatcher;
  
  public $fireTimeUs;
  protected $jobsettedServerSpecType = JobsettedServerSpec::class;
  protected $jobsettedServerSpecDataType = '';
  
  public $key;
  protected $rpcOptionsType = RpcOptions::class;
  protected $rpcOptionsDataType = '';
  
  public $sliceFireTimeUs;
  protected $triggerActionType = TriggerAction::class;
  protected $triggerActionDataType = '';
  protected $triggerKeyType = TriggerKey::class;
  protected $triggerKeyDataType = '';

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setBatchTimeUs($batchTimeUs)
  {
    $this->batchTimeUs = $batchTimeUs;
  }
  
  public function getBatchTimeUs()
  {
    return $this->batchTimeUs;
  }
  
  public function setDispatchId($dispatchId)
  {
    $this->dispatchId = $dispatchId;
  }
  
  public function getDispatchId()
  {
    return $this->dispatchId;
  }
  
  public function setDispatcher($dispatcher)
  {
    $this->dispatcher = $dispatcher;
  }
  
  public function getDispatcher()
  {
    return $this->dispatcher;
  }
  
  public function setFireTimeUs($fireTimeUs)
  {
    $this->fireTimeUs = $fireTimeUs;
  }
  
  public function getFireTimeUs()
  {
    return $this->fireTimeUs;
  }
  
  public function setJobsettedServerSpec(JobsettedServerSpec $jobsettedServerSpec)
  {
    $this->jobsettedServerSpec = $jobsettedServerSpec;
  }
  
  public function getJobsettedServerSpec()
  {
    return $this->jobsettedServerSpec;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setRpcOptions(RpcOptions $rpcOptions)
  {
    $this->rpcOptions = $rpcOptions;
  }
  
  public function getRpcOptions()
  {
    return $this->rpcOptions;
  }
  
  public function setSliceFireTimeUs($sliceFireTimeUs)
  {
    $this->sliceFireTimeUs = $sliceFireTimeUs;
  }
  
  public function getSliceFireTimeUs()
  {
    return $this->sliceFireTimeUs;
  }
  
  public function setTriggerAction(TriggerAction $triggerAction)
  {
    $this->triggerAction = $triggerAction;
  }
  
  public function getTriggerAction()
  {
    return $this->triggerAction;
  }
  
  public function setTriggerKey(TriggerKey $triggerKey)
  {
    $this->triggerKey = $triggerKey;
  }
  
  public function getTriggerKey()
  {
    return $this->triggerKey;
  }
}


class_alias(Trigger::class, 'Google_Service_CloudSearch_Trigger');
