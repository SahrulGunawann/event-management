<?php


namespace Google\Service\GameServices;

class Condition extends \Google\Collection
{
  protected $collection_key = 'values';
  
  public $iam;
  
  public $op;
  
  public $svc;
  
  public $sys;
  
  public $values;

  
  public function setIam($iam)
  {
    $this->iam = $iam;
  }
  
  public function getIam()
  {
    return $this->iam;
  }
  
  public function setOp($op)
  {
    $this->op = $op;
  }
  
  public function getOp()
  {
    return $this->op;
  }
  
  public function setSvc($svc)
  {
    $this->svc = $svc;
  }
  
  public function getSvc()
  {
    return $this->svc;
  }
  
  public function setSys($sys)
  {
    $this->sys = $sys;
  }
  
  public function getSys()
  {
    return $this->sys;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(Condition::class, 'Google_Service_GameServices_Condition');
