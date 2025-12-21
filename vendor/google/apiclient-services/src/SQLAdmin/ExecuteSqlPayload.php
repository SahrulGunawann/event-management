<?php


namespace Google\Service\SQLAdmin;

class ExecuteSqlPayload extends \Google\Model
{
  
  public const PARTIAL_RESULT_MODE_PARTIAL_RESULT_MODE_UNSPECIFIED = 'PARTIAL_RESULT_MODE_UNSPECIFIED';
  
  public const PARTIAL_RESULT_MODE_FAIL_PARTIAL_RESULT = 'FAIL_PARTIAL_RESULT';
  
  public const PARTIAL_RESULT_MODE_ALLOW_PARTIAL_RESULT = 'ALLOW_PARTIAL_RESULT';
  
  public $autoIamAuthn;
  
  public $database;
  
  public $partialResultMode;
  
  public $rowLimit;
  
  public $sqlStatement;
  
  public $user;

  
  public function setAutoIamAuthn($autoIamAuthn)
  {
    $this->autoIamAuthn = $autoIamAuthn;
  }
  
  public function getAutoIamAuthn()
  {
    return $this->autoIamAuthn;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setPartialResultMode($partialResultMode)
  {
    $this->partialResultMode = $partialResultMode;
  }
  
  public function getPartialResultMode()
  {
    return $this->partialResultMode;
  }
  
  public function setRowLimit($rowLimit)
  {
    $this->rowLimit = $rowLimit;
  }
  
  public function getRowLimit()
  {
    return $this->rowLimit;
  }
  
  public function setSqlStatement($sqlStatement)
  {
    $this->sqlStatement = $sqlStatement;
  }
  
  public function getSqlStatement()
  {
    return $this->sqlStatement;
  }
  
  public function setUser($user)
  {
    $this->user = $user;
  }
  
  public function getUser()
  {
    return $this->user;
  }
}


class_alias(ExecuteSqlPayload::class, 'Google_Service_SQLAdmin_ExecuteSqlPayload');
