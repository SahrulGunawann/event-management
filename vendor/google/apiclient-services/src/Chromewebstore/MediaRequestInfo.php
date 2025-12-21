<?php


namespace Google\Service\Chromewebstore;

class MediaRequestInfo extends \Google\Model
{
  
  public $currentBytes;
  
  public $customData;
  
  public $diffObjectVersion;
  
  public $finalStatus;
  
  public $notificationType;
  
  public $physicalHeaders;
  
  public $requestId;
  
  public $requestReceivedParamsServingInfo;
  
  public $totalBytes;
  
  public $totalBytesIsEstimated;

  
  public function setCurrentBytes($currentBytes)
  {
    $this->currentBytes = $currentBytes;
  }
  
  public function getCurrentBytes()
  {
    return $this->currentBytes;
  }
  
  public function setCustomData($customData)
  {
    $this->customData = $customData;
  }
  
  public function getCustomData()
  {
    return $this->customData;
  }
  
  public function setDiffObjectVersion($diffObjectVersion)
  {
    $this->diffObjectVersion = $diffObjectVersion;
  }
  
  public function getDiffObjectVersion()
  {
    return $this->diffObjectVersion;
  }
  
  public function setFinalStatus($finalStatus)
  {
    $this->finalStatus = $finalStatus;
  }
  
  public function getFinalStatus()
  {
    return $this->finalStatus;
  }
  
  public function setNotificationType($notificationType)
  {
    $this->notificationType = $notificationType;
  }
  
  public function getNotificationType()
  {
    return $this->notificationType;
  }
  
  public function setPhysicalHeaders($physicalHeaders)
  {
    $this->physicalHeaders = $physicalHeaders;
  }
  
  public function getPhysicalHeaders()
  {
    return $this->physicalHeaders;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setRequestReceivedParamsServingInfo($requestReceivedParamsServingInfo)
  {
    $this->requestReceivedParamsServingInfo = $requestReceivedParamsServingInfo;
  }
  
  public function getRequestReceivedParamsServingInfo()
  {
    return $this->requestReceivedParamsServingInfo;
  }
  
  public function setTotalBytes($totalBytes)
  {
    $this->totalBytes = $totalBytes;
  }
  
  public function getTotalBytes()
  {
    return $this->totalBytes;
  }
  
  public function setTotalBytesIsEstimated($totalBytesIsEstimated)
  {
    $this->totalBytesIsEstimated = $totalBytesIsEstimated;
  }
  
  public function getTotalBytesIsEstimated()
  {
    return $this->totalBytesIsEstimated;
  }
}


class_alias(MediaRequestInfo::class, 'Google_Service_Chromewebstore_MediaRequestInfo');
