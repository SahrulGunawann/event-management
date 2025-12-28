<?php


namespace Google\Service\DisplayVideo;

class CustomBiddingAlgorithmRules extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACCEPTED = 'ACCEPTED';
  
  public const STATE_REJECTED = 'REJECTED';
  
  public $active;
  
  public $createTime;
  
  public $customBiddingAlgorithmId;
  
  public $customBiddingAlgorithmRulesId;
  protected $errorType = CustomBiddingAlgorithmRulesError::class;
  protected $errorDataType = '';
  
  public $name;
  protected $rulesType = CustomBiddingAlgorithmRulesRef::class;
  protected $rulesDataType = '';
  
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
  
  public function setCustomBiddingAlgorithmRulesId($customBiddingAlgorithmRulesId)
  {
    $this->customBiddingAlgorithmRulesId = $customBiddingAlgorithmRulesId;
  }
  
  public function getCustomBiddingAlgorithmRulesId()
  {
    return $this->customBiddingAlgorithmRulesId;
  }
  
  public function setError(CustomBiddingAlgorithmRulesError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRules(CustomBiddingAlgorithmRulesRef $rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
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


class_alias(CustomBiddingAlgorithmRules::class, 'Google_Service_DisplayVideo_CustomBiddingAlgorithmRules');
