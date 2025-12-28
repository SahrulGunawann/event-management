<?php


namespace Google\Service\SaaSServiceManagement;

class VariableMapping extends \Google\Model
{
  protected $fromType = FromMapping::class;
  protected $fromDataType = '';
  protected $toType = ToMapping::class;
  protected $toDataType = '';
  
  public $variable;

  
  public function setFrom(FromMapping $from)
  {
    $this->from = $from;
  }
  
  public function getFrom()
  {
    return $this->from;
  }
  
  public function setTo(ToMapping $to)
  {
    $this->to = $to;
  }
  
  public function getTo()
  {
    return $this->to;
  }
  
  public function setVariable($variable)
  {
    $this->variable = $variable;
  }
  
  public function getVariable()
  {
    return $this->variable;
  }
}


class_alias(VariableMapping::class, 'Google_Service_SaaSServiceManagement_VariableMapping');
