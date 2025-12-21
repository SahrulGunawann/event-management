<?php


namespace Google\Service\NetworkManagement;

class DeliverInfo extends \Google\Model
{
  
  public const GOOGLE_SERVICE_TYPE_GOOGLE_SERVICE_TYPE_UNSPECIFIED = 'GOOGLE_SERVICE_TYPE_UNSPECIFIED';
  
  public const GOOGLE_SERVICE_TYPE_IAP = 'IAP';
  
  public const GOOGLE_SERVICE_TYPE_GFE_PROXY_OR_HEALTH_CHECK_PROBER = 'GFE_PROXY_OR_HEALTH_CHECK_PROBER';
  
  public const GOOGLE_SERVICE_TYPE_CLOUD_DNS = 'CLOUD_DNS';
  
  public const GOOGLE_SERVICE_TYPE_PRIVATE_GOOGLE_ACCESS = 'PRIVATE_GOOGLE_ACCESS';
  
  public const GOOGLE_SERVICE_TYPE_SERVERLESS_VPC_ACCESS = 'SERVERLESS_VPC_ACCESS';
  
  public const TARGET_TARGET_UNSPECIFIED = 'TARGET_UNSPECIFIED';
  
  public const TARGET_INSTANCE = 'INSTANCE';
  
  public const TARGET_INTERNET = 'INTERNET';
  
  public const TARGET_GOOGLE_API = 'GOOGLE_API';
  
  public const TARGET_GKE_MASTER = 'GKE_MASTER';
  
  public const TARGET_CLOUD_SQL_INSTANCE = 'CLOUD_SQL_INSTANCE';
  
  public const TARGET_PSC_PUBLISHED_SERVICE = 'PSC_PUBLISHED_SERVICE';
  
  public const TARGET_PSC_GOOGLE_API = 'PSC_GOOGLE_API';
  
  public const TARGET_PSC_VPC_SC = 'PSC_VPC_SC';
  
  public const TARGET_SERVERLESS_NEG = 'SERVERLESS_NEG';
  
  public const TARGET_STORAGE_BUCKET = 'STORAGE_BUCKET';
  
  public const TARGET_PRIVATE_NETWORK = 'PRIVATE_NETWORK';
  
  public const TARGET_CLOUD_FUNCTION = 'CLOUD_FUNCTION';
  
  public const TARGET_APP_ENGINE_VERSION = 'APP_ENGINE_VERSION';
  
  public const TARGET_CLOUD_RUN_REVISION = 'CLOUD_RUN_REVISION';
  
  public const TARGET_GOOGLE_MANAGED_SERVICE = 'GOOGLE_MANAGED_SERVICE';
  
  public const TARGET_REDIS_INSTANCE = 'REDIS_INSTANCE';
  
  public const TARGET_REDIS_CLUSTER = 'REDIS_CLUSTER';
  
  public $googleServiceType;
  
  public $ipAddress;
  
  public $pscGoogleApiTarget;
  
  public $resourceUri;
  
  public $storageBucket;
  
  public $target;

  
  public function setGoogleServiceType($googleServiceType)
  {
    $this->googleServiceType = $googleServiceType;
  }
  
  public function getGoogleServiceType()
  {
    return $this->googleServiceType;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
  
  public function setPscGoogleApiTarget($pscGoogleApiTarget)
  {
    $this->pscGoogleApiTarget = $pscGoogleApiTarget;
  }
  
  public function getPscGoogleApiTarget()
  {
    return $this->pscGoogleApiTarget;
  }
  
  public function setResourceUri($resourceUri)
  {
    $this->resourceUri = $resourceUri;
  }
  
  public function getResourceUri()
  {
    return $this->resourceUri;
  }
  
  public function setStorageBucket($storageBucket)
  {
    $this->storageBucket = $storageBucket;
  }
  
  public function getStorageBucket()
  {
    return $this->storageBucket;
  }
  
  public function setTarget($target)
  {
    $this->target = $target;
  }
  
  public function getTarget()
  {
    return $this->target;
  }
}


class_alias(DeliverInfo::class, 'Google_Service_NetworkManagement_DeliverInfo');
