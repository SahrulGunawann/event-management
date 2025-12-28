<?php


namespace Google\Service\DisplayVideo;

class CustomBiddingScript extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACCEPTED = 'ACCEPTED';
  
  public const STATE_REJECTED = 'REJECTED';
  
  public const STATE_PENDING = 'PENDING';
  protected $collection_key = 'errors';
  
  public $active;
  
  public $createTime;
  
  public $customBiddingAlgorithmId;
  
  public $customBiddingScriptId;
  protected $errorsType = ScriptError::class;
  protected $errorsDataType = 'array';
  
  public $name;
  protected $scriptType = CustomBiddingScriptRef::class;
  protected $scriptDataType = '';
  
  public $state;

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomBiddingAlgorithmId($customBiddingAlgorithmId)
  {
    $this->customBiddingAlgorithmId = $customBiddingAlgorithmId;
  }
  
  public function getCustomBiddingAlgorithmId()
  {
    return $this->customBiddingAlgorithmId;
  }
  
  public function setCustomBiddingScriptId($customBiddingScriptId)
  {
    $this->customBiddingScriptId = $customBiddingScriptId;
  }
  
  public function getCustomBiddingScriptId()
  {
    return $this->customBiddingScriptId;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setScript(CustomBiddingScriptRef $script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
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


class_alias(CustomBiddingScript::class, 'Google_Service_DisplayVideo_CustomBiddingScript');
