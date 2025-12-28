<?php


namespace Google\Service\Dataproc;

class AccumulableInfo extends \Google\Model
{
  
  public $accumullableInfoId;
  
  public $name;
  
  public $update;
  
  public $value;

  
  public function setAccumullableInfoId($accumullableInfoId)
  {
    $this->accumullableInfoId = $accumullableInfoId;
  }
  
  public function getAccumullableInfoId()
  {
    return $this->accumullableInfoId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdate($update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(AccumulableInfo::class, 'Google_Service_Dataproc_AccumulableInfo');
