<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudOrgpolicyV2PolicySpec extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $etag;
  
  public $inheritFromParent;
  
  public $reset;
  protected $rulesType = GoogleCloudOrgpolicyV2PolicySpecPolicyRule::class;
  protected $rulesDataType = 'array';
  
  public $updateTime;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInheritFromParent($inheritFromParent)
  {
    $this->inheritFromParent = $inheritFromParent;
  }
  
  public function getInheritFromParent()
  {
    return $this->inheritFromParent;
  }
  
  public function setReset($reset)
  {
    $this->reset = $reset;
  }
  
  public function getReset()
  {
    return $this->reset;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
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


class_alias(GoogleCloudOrgpolicyV2PolicySpec::class, 'Google_Service_PolicySimulator_GoogleCloudOrgpolicyV2PolicySpec');
