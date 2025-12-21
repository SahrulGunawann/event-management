<?php


namespace Google\Service\NetworkManagement;

class ReachabilityDetails extends \Google\Collection
{
  
  public const RESULT_RESULT_UNSPECIFIED = 'RESULT_UNSPECIFIED';
  
  public const RESULT_REACHABLE = 'REACHABLE';
  
  public const RESULT_UNREACHABLE = 'UNREACHABLE';
  
  public const RESULT_AMBIGUOUS = 'AMBIGUOUS';
  
  public const RESULT_UNDETERMINED = 'UNDETERMINED';
  protected $collection_key = 'traces';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $result;
  protected $tracesType = Trace::class;
  protected $tracesDataType = 'array';
  
  public $verifyTime;

  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setTraces($traces)
  {
    $this->traces = $traces;
  }
  
  public function getTraces()
  {
    return $this->traces;
  }
  
  public function setVerifyTime($verifyTime)
  {
    $this->verifyTime = $verifyTime;
  }
  
  public function getVerifyTime()
  {
    return $this->verifyTime;
  }
}


class_alias(ReachabilityDetails::class, 'Google_Service_NetworkManagement_ReachabilityDetails');
