<?php


namespace Google\Service\BeyondCorp;

class Tunnelv1ProtoTunnelerInfo extends \Google\Model
{
  
  public $backoffRetryCount;
  
  public $id;
  protected $latestErrType = Tunnelv1ProtoTunnelerError::class;
  protected $latestErrDataType = '';
  
  public $latestRetryTime;
  
  public $totalRetryCount;

  
  public function setBackoffRetryCount($backoffRetryCount)
  {
    $this->backoffRetryCount = $backoffRetryCount;
  }
  
  public function getBackoffRetryCount()
  {
    return $this->backoffRetryCount;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLatestErr(Tunnelv1ProtoTunnelerError $latestErr)
  {
    $this->latestErr = $latestErr;
  }
  
  public function getLatestErr()
  {
    return $this->latestErr;
  }
  
  public function setLatestRetryTime($latestRetryTime)
  {
    $this->latestRetryTime = $latestRetryTime;
  }
  
  public function getLatestRetryTime()
  {
    return $this->latestRetryTime;
  }
  
  public function setTotalRetryCount($totalRetryCount)
  {
    $this->totalRetryCount = $totalRetryCount;
  }
  
  public function getTotalRetryCount()
  {
    return $this->totalRetryCount;
  }
}


class_alias(Tunnelv1ProtoTunnelerInfo::class, 'Google_Service_BeyondCorp_Tunnelv1ProtoTunnelerInfo');
