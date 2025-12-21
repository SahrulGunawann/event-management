<?php


namespace Google\Service\Compute;

class RouterStatusResponse extends \Google\Model
{
  
  public $kind;
  protected $resultType = RouterStatus::class;
  protected $resultDataType = '';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setResult(RouterStatus $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(RouterStatusResponse::class, 'Google_Service_Compute_RouterStatusResponse');
