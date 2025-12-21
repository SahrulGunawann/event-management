<?php


namespace Google\Service\FirebaseHosting;

class HttpUpdate extends \Google\Model
{
  protected $checkErrorType = Status::class;
  protected $checkErrorDataType = '';
  
  public $desired;
  
  public $discovered;
  
  public $lastCheckTime;
  
  public $path;

  
  public function setCheckError(Status $checkError)
  {
    $this->checkError = $checkError;
  }
  
  public function getCheckError()
  {
    return $this->checkError;
  }
  
  public function setDesired($desired)
  {
    $this->desired = $desired;
  }
  
  public function getDesired()
  {
    return $this->desired;
  }
  
  public function setDiscovered($discovered)
  {
    $this->discovered = $discovered;
  }
  
  public function getDiscovered()
  {
    return $this->discovered;
  }
  
  public function setLastCheckTime($lastCheckTime)
  {
    $this->lastCheckTime = $lastCheckTime;
  }
  
  public function getLastCheckTime()
  {
    return $this->lastCheckTime;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(HttpUpdate::class, 'Google_Service_FirebaseHosting_HttpUpdate');
