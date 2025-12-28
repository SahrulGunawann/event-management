<?php


namespace Google\Service\Compute;

class SslCertificateManagedSslCertificate extends \Google\Collection
{
  
  public const STATUS_ACTIVE = 'ACTIVE';
  public const STATUS_MANAGED_CERTIFICATE_STATUS_UNSPECIFIED = 'MANAGED_CERTIFICATE_STATUS_UNSPECIFIED';
  
  public const STATUS_PROVISIONING = 'PROVISIONING';
  
  public const STATUS_PROVISIONING_FAILED = 'PROVISIONING_FAILED';
  
  public const STATUS_PROVISIONING_FAILED_PERMANENTLY = 'PROVISIONING_FAILED_PERMANENTLY';
  
  public const STATUS_RENEWAL_FAILED = 'RENEWAL_FAILED';
  protected $collection_key = 'domains';
  
  public $domainStatus;
  
  public $domains;
  
  public $status;

  
  public function setDomainStatus($domainStatus)
  {
    $this->domainStatus = $domainStatus;
  }
  
  public function getDomainStatus()
  {
    return $this->domainStatus;
  }
  
  public function setDomains($domains)
  {
    $this->domains = $domains;
  }
  
  public function getDomains()
  {
    return $this->domains;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(SslCertificateManagedSslCertificate::class, 'Google_Service_Compute_SslCertificateManagedSslCertificate');
