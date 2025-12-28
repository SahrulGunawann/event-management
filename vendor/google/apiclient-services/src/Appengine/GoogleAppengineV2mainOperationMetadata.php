<?php


namespace Google\Service\Appengine;

class GoogleAppengineV2mainOperationMetadata extends \Google\Collection
{
  protected $collection_key = 'warning';
  public $apiVersion;
  public $createTime;
  public $endTime;
  public $ephemeralMessage;
  public $requestedCancellation;
  public $statusMessage;
  public $target;
  public $verb;
  public $warning;

  public function setApiVersion($apiVersion)
  {
    $this->apiVersion = $apiVersion;
  }
  public function getApiVersion()
  {
    return $this->apiVersion;
  }
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  public function getCreateTime()
  {
    return $this->createTime;
  }
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  public function getEndTime()
  {
    return $this->endTime;
  }
  public function setEphemeralMessage($ephemeralMessage)
  {
    $this->ephemeralMessage = $ephemeralMessage;
  }
  public function getEphemeralMessage()
  {
    return $this->ephemeralMessage;
  }
  public function setRequestedCancellation($requestedCancellation)
  {
    $this->requestedCancellation = $requestedCancellation;
  }
  public function getRequestedCancellation()
  {
    return $this->requestedCancellation;
  }
  public function setStatusMessage($statusMessage)
  {
    $this->statusMessage = $statusMessage;
  }
  public function getStatusMessage()
  {
    return $this->statusMessage;
  }
  public function setTarget($target)
  {
    $this->target = $target;
  }
  public function getTarget()
  {
    return $this->target;
  }
  public function setVerb($verb)
  {
    $this->verb = $verb;
  }
  public function getVerb()
  {
    return $this->verb;
  }
  public function setWarning($warning)
  {
    $this->warning = $warning;
  }
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(GoogleAppengineV2mainOperationMetadata::class, 'Google_Service_Appengine_GoogleAppengineV2mainOperationMetadata');
