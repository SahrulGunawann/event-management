<?php


namespace Google\Service\FirebaseRules;

class FunctionMock extends \Google\Collection
{
  protected $collection_key = 'args';
  protected $argsType = Arg::class;
  protected $argsDataType = 'array';
  
  public $function;
  protected $resultType = Result::class;
  protected $resultDataType = '';

  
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
  
  public function setResult(Result $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(FunctionMock::class, 'Google_Service_FirebaseRules_FunctionMock');
