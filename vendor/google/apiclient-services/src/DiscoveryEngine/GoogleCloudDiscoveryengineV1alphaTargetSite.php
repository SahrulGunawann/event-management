<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaTargetSite extends \Google\Model
{
  
  public const INDEXING_STATUS_INDEXING_STATUS_UNSPECIFIED = 'INDEXING_STATUS_UNSPECIFIED';
  
  public const INDEXING_STATUS_PENDING = 'PENDING';
  
  public const INDEXING_STATUS_FAILED = 'FAILED';
  
  public const INDEXING_STATUS_SUCCEEDED = 'SUCCEEDED';
  
  public const INDEXING_STATUS_DELETING = 'DELETING';
  
  public const INDEXING_STATUS_CANCELLABLE = 'CANCELLABLE';
  
  public const INDEXING_STATUS_CANCELLED = 'CANCELLED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_INCLUDE = 'INCLUDE';
  
  public const TYPE_EXCLUDE = 'EXCLUDE';
  
  public $exactMatch;
  protected $failureReasonType = GoogleCloudDiscoveryengineV1alphaTargetSiteFailureReason::class;
  protected $failureReasonDataType = '';
  
  public $generatedUriPattern;
  
  public $indexingStatus;
  
  public $name;
  
  public $providedUriPattern;
  
  public $rootDomainUri;
  protected $siteVerificationInfoType = GoogleCloudDiscoveryengineV1alphaSiteVerificationInfo::class;
  protected $siteVerificationInfoDataType = '';
  
  public $type;
  
  public $updateTime;

  
  public function setExactMatch($exactMatch)
  {
    $this->exactMatch = $exactMatch;
  }
  
  public function getExactMatch()
  {
    return $this->exactMatch;
  }
  
  public function setFailureReason(GoogleCloudDiscoveryengineV1alphaTargetSiteFailureReason $failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setGeneratedUriPattern($generatedUriPattern)
  {
    $this->generatedUriPattern = $generatedUriPattern;
  }
  
  public function getGeneratedUriPattern()
  {
    return $this->generatedUriPattern;
  }
  
  public function setIndexingStatus($indexingStatus)
  {
    $this->indexingStatus = $indexingStatus;
  }
  
  public function getIndexingStatus()
  {
    return $this->indexingStatus;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProvidedUriPattern($providedUriPattern)
  {
    $this->providedUriPattern = $providedUriPattern;
  }
  
  public function getProvidedUriPattern()
  {
    return $this->providedUriPattern;
  }
  
  public function setRootDomainUri($rootDomainUri)
  {
    $this->rootDomainUri = $rootDomainUri;
  }
  
  public function getRootDomainUri()
  {
    return $this->rootDomainUri;
  }
  
  public function setSiteVerificationInfo(GoogleCloudDiscoveryengineV1alphaSiteVerificationInfo $siteVerificationInfo)
  {
    $this->siteVerificationInfo = $siteVerificationInfo;
  }
  
  public function getSiteVerificationInfo()
  {
    return $this->siteVerificationInfo;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaTargetSite::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaTargetSite');
