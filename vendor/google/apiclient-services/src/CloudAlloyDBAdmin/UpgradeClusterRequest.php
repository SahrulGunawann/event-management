<?php


namespace Google\Service\CloudAlloyDBAdmin;

class UpgradeClusterRequest extends \Google\Model
{
  
  public const VERSION_DATABASE_VERSION_UNSPECIFIED = 'DATABASE_VERSION_UNSPECIFIED';
  
  public const VERSION_POSTGRES_13 = 'POSTGRES_13';
  
  public const VERSION_POSTGRES_14 = 'POSTGRES_14';
  
  public const VERSION_POSTGRES_15 = 'POSTGRES_15';
  
  public const VERSION_POSTGRES_16 = 'POSTGRES_16';
  
  public const VERSION_POSTGRES_17 = 'POSTGRES_17';
  
  public $etag;
  
  public $requestId;
  
  public $validateOnly;
  
  public $version;

  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(UpgradeClusterRequest::class, 'Google_Service_CloudAlloyDBAdmin_UpgradeClusterRequest');
