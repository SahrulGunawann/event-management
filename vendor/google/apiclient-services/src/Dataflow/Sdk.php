<?php


namespace Google\Service\Dataflow;

class Sdk extends \Google\Collection
{
  protected $collection_key = 'stacks';
  
  public $sdkId;
  protected $stacksType = Stack::class;
  protected $stacksDataType = 'array';

  
  public function setSdkId($sdkId)
  {
    $this->sdkId = $sdkId;
  }
  
  public function getSdkId()
  {
    return $this->sdkId;
  }
  
  public function setStacks($stacks)
  {
    $this->stacks = $stacks;
  }
  
  public function getStacks()
  {
    return $this->stacks;
  }
}


class_alias(Sdk::class, 'Google_Service_Dataflow_Sdk');
