<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1InvalidRule extends \Google\Model
{
  
  public $error;
  protected $ruleType = GoogleCloudContentwarehouseV1Rule::class;
  protected $ruleDataType = '';

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setRule(GoogleCloudContentwarehouseV1Rule $rule)
  {
    $this->rule = $rule;
  }
  
  public function getRule()
  {
    return $this->rule;
  }
}


class_alias(GoogleCloudContentwarehouseV1InvalidRule::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1InvalidRule');
