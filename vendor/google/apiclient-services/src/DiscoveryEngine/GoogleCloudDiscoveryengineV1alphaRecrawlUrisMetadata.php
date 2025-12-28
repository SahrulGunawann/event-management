<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaRecrawlUrisMetadata extends \Google\Collection
{
  protected $collection_key = 'urisNotMatchingTargetSites';
  
  public $createTime;
  
  public $invalidUris;
  
  public $invalidUrisCount;
  
  public $noindexUris;
  
  public $noindexUrisCount;
  
  public $pendingCount;
  
  public $quotaExceededCount;
  
  public $successCount;
  
  public $updateTime;
  
  public $urisNotMatchingTargetSites;
  
  public $urisNotMatchingTargetSitesCount;
  
  public $validUrisCount;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setInvalidUris($invalidUris)
  {
    $this->invalidUris = $invalidUris;
  }
  
  public function getInvalidUris()
  {
    return $this->invalidUris;
  }
  
  public function setInvalidUrisCount($invalidUrisCount)
  {
    $this->invalidUrisCount = $invalidUrisCount;
  }
  
  public function getInvalidUrisCount()
  {
    return $this->invalidUrisCount;
  }
  
  public function setNoindexUris($noindexUris)
  {
    $this->noindexUris = $noindexUris;
  }
  
  public function getNoindexUris()
  {
    return $this->noindexUris;
  }
  
  public function setNoindexUrisCount($noindexUrisCount)
  {
    $this->noindexUrisCount = $noindexUrisCount;
  }
  
  public function getNoindexUrisCount()
  {
    return $this->noindexUrisCount;
  }
  
  public function setPendingCount($pendingCount)
  {
    $this->pendingCount = $pendingCount;
  }
  
  public function getPendingCount()
  {
    return $this->pendingCount;
  }
  
  public function setQuotaExceededCount($quotaExceededCount)
  {
    $this->quotaExceededCount = $quotaExceededCount;
  }
  
  public function getQuotaExceededCount()
  {
    return $this->quotaExceededCount;
  }
  
  public function setSuccessCount($successCount)
  {
    $this->successCount = $successCount;
  }
  
  public function getSuccessCount()
  {
    return $this->successCount;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUrisNotMatchingTargetSites($urisNotMatchingTargetSites)
  {
    $this->urisNotMatchingTargetSites = $urisNotMatchingTargetSites;
  }
  
  public function getUrisNotMatchingTargetSites()
  {
    return $this->urisNotMatchingTargetSites;
  }
  
  public function setUrisNotMatchingTargetSitesCount($urisNotMatchingTargetSitesCount)
  {
    $this->urisNotMatchingTargetSitesCount = $urisNotMatchingTargetSitesCount;
  }
  
  public function getUrisNotMatchingTargetSitesCount()
  {
    return $this->urisNotMatchingTargetSitesCount;
  }
  
  public function setValidUrisCount($validUrisCount)
  {
    $this->validUrisCount = $validUrisCount;
  }
  
  public function getValidUrisCount()
  {
    return $this->validUrisCount;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaRecrawlUrisMetadata::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaRecrawlUrisMetadata');
