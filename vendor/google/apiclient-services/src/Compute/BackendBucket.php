<?php


namespace Google\Service\Compute;

class BackendBucket extends \Google\Collection
{
  
  public const COMPRESSION_MODE_AUTOMATIC = 'AUTOMATIC';
  
  public const COMPRESSION_MODE_DISABLED = 'DISABLED';
  
  public const LOAD_BALANCING_SCHEME_INTERNAL_MANAGED = 'INTERNAL_MANAGED';
  protected $collection_key = 'usedBy';
  
  public $bucketName;
  protected $cdnPolicyType = BackendBucketCdnPolicy::class;
  protected $cdnPolicyDataType = '';
  
  public $compressionMode;
  
  public $creationTimestamp;
  
  public $customResponseHeaders;
  
  public $description;
  
  public $edgeSecurityPolicy;
  
  public $enableCdn;
  
  public $id;
  
  public $kind;
  
  public $loadBalancingScheme;
  
  public $name;
  protected $paramsType = BackendBucketParams::class;
  protected $paramsDataType = '';
  
  public $selfLink;
  protected $usedByType = BackendBucketUsedBy::class;
  protected $usedByDataType = 'array';

  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setCdnPolicy(BackendBucketCdnPolicy $cdnPolicy)
  {
    $this->cdnPolicy = $cdnPolicy;
  }
  
  public function getCdnPolicy()
  {
    return $this->cdnPolicy;
  }
  
  public function setCompressionMode($compressionMode)
  {
    $this->compressionMode = $compressionMode;
  }
  
  public function getCompressionMode()
  {
    return $this->compressionMode;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setCustomResponseHeaders($customResponseHeaders)
  {
    $this->customResponseHeaders = $customResponseHeaders;
  }
  
  public function getCustomResponseHeaders()
  {
    return $this->customResponseHeaders;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEdgeSecurityPolicy($edgeSecurityPolicy)
  {
    $this->edgeSecurityPolicy = $edgeSecurityPolicy;
  }
  
  public function getEdgeSecurityPolicy()
  {
    return $this->edgeSecurityPolicy;
  }
  
  public function setEnableCdn($enableCdn)
  {
    $this->enableCdn = $enableCdn;
  }
  
  public function getEnableCdn()
  {
    return $this->enableCdn;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLoadBalancingScheme($loadBalancingScheme)
  {
    $this->loadBalancingScheme = $loadBalancingScheme;
  }
  
  public function getLoadBalancingScheme()
  {
    return $this->loadBalancingScheme;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParams(BackendBucketParams $params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUsedBy($usedBy)
  {
    $this->usedBy = $usedBy;
  }
  
  public function getUsedBy()
  {
    return $this->usedBy;
  }
}


class_alias(BackendBucket::class, 'Google_Service_Compute_BackendBucket');
