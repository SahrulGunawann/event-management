<?php


namespace Google\Service\TagManager;

class Container extends \Google\Collection
{
  protected $collection_key = 'usageContext';
  
  public $accountId;
  
  public $containerId;
  
  public $domainName;
  protected $featuresType = ContainerFeatures::class;
  protected $featuresDataType = '';
  
  public $fingerprint;
  
  public $name;
  
  public $notes;
  
  public $path;
  
  public $publicId;
  
  public $tagIds;
  
  public $tagManagerUrl;
  
  public $taggingServerUrls;
  
  public $usageContext;

  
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
  
  public function setDomainName($domainName)
  {
    $this->domainName = $domainName;
  }
  
  public function getDomainName()
  {
    return $this->domainName;
  }
  
  public function setFeatures(ContainerFeatures $features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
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
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPublicId($publicId)
  {
    $this->publicId = $publicId;
  }
  
  public function getPublicId()
  {
    return $this->publicId;
  }
  
  public function setTagIds($tagIds)
  {
    $this->tagIds = $tagIds;
  }
  
  public function getTagIds()
  {
    return $this->tagIds;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
  
  public function setTaggingServerUrls($taggingServerUrls)
  {
    $this->taggingServerUrls = $taggingServerUrls;
  }
  
  public function getTaggingServerUrls()
  {
    return $this->taggingServerUrls;
  }
  
  public function setUsageContext($usageContext)
  {
    $this->usageContext = $usageContext;
  }
  
  public function getUsageContext()
  {
    return $this->usageContext;
  }
}


class_alias(Container::class, 'Google_Service_TagManager_Container');
