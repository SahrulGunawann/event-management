<?php


namespace Google\Service\Digitalassetlinks;

class ListResponse extends \Google\Collection
{
  protected $collection_key = 'statements';
  
  public $debugString;
  
  public $errorCode;
  
  public $maxAge;
  protected $statementsType = Statement::class;
  protected $statementsDataType = 'array';

  
  public function setDebugString($debugString)
  {
    $this->debugString = $debugString;
  }
  
  public function getDebugString()
  {
    return $this->debugString;
  }
  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setMaxAge($maxAge)
  {
    $this->maxAge = $maxAge;
  }
  
  public function getMaxAge()
  {
    return $this->maxAge;
  }
  
  public function setStatements($statements)
  {
    $this->statements = $statements;
  }
  
  public function getStatements()
  {
    return $this->statements;
  }
}


class_alias(ListResponse::class, 'Google_Service_Digitalassetlinks_ListResponse');
