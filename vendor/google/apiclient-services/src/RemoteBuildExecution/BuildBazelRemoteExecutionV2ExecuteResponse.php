<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2ExecuteResponse extends \Google\Model
{
  public $cachedResult;
  public $message;
  protected $resultType = BuildBazelRemoteExecutionV2ActionResult::class;
  protected $resultDataType = '';
  protected $serverLogsType = BuildBazelRemoteExecutionV2LogFile::class;
  protected $serverLogsDataType = 'map';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

  public function setCachedResult($cachedResult)
  {
    $this->cachedResult = $cachedResult;
  }
  public function getCachedResult()
  {
    return $this->cachedResult;
  }
  public function setMessage($message)
  {
    $this->message = $message;
  }
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setResult(BuildBazelRemoteExecutionV2ActionResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setServerLogs($serverLogs)
  {
    $this->serverLogs = $serverLogs;
  }
  
  public function getServerLogs()
  {
    return $this->serverLogs;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(BuildBazelRemoteExecutionV2ExecuteResponse::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2ExecuteResponse');
