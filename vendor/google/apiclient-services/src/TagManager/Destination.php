<?php


namespace Google\Service\TagManager;

class Destination extends \Google\Model
{
  
  public $accountId;
  
  public $containerId;
  
  public $destinationId;
  
  public $destinationLinkId;
  
  public $fingerprint;
  
  public $name;
  
  public $path;
  
  public $tagManagerUrl;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setDestinationId($destinationId)
  {
    $this->destinationId = $destinationId;
  }
  
  public function getDestinationId()
  {
    return $this->destinationId;
  }
  
  public function setDestinationLinkId($destinationLinkId)
  {
    $this->destinationLinkId = $destinationLinkId;
  }
  
  public function getDestinationLinkId()
  {
    return $this->destinationLinkId;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
}


class_alias(Destination::class, 'Google_Service_TagManager_Destination');
