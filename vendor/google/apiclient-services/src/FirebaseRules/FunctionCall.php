<?php


namespace Google\Service\FirebaseRules;

class FunctionCall extends \Google\Collection
{
  protected $collection_key = 'args';
  
  public $args;
  
  public $function;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setFunction($function)
  {
    $this->function = $function;
  }
  
  public function getFunction()
  {
    return $this->function;
  }
}


class_alias(FunctionCall::class, 'Google_Service_FirebaseRules_FunctionCall');
