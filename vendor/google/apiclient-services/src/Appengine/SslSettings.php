<?php


namespace Google\Service\Appengine;

class SslSettings extends \Google\Model
{
  
  public const SSL_MANAGEMENT_TYPE_SSL_MANAGEMENT_TYPE_UNSPECIFIED = 'SSL_MANAGEMENT_TYPE_UNSPECIFIED';
  
  public const SSL_MANAGEMENT_TYPE_AUTOMATIC = 'AUTOMATIC';
  
  public const SSL_MANAGEMENT_TYPE_MANUAL = 'MANUAL';
  
  public $certificateId;
  
  public $pendingManagedCertificateId;
  
  public $sslManagementType;

  
  public function setCertificateId($certificateId)
  {
    $this->certificateId = $certificateId;
  }
  
  public function getCertificateId()
  {
    return $this->certificateId;
  }
  
  public function setPendingManagedCertificateId($pendingManagedCertificateId)
  {
    $this->pendingManagedCertificateId = $pendingManagedCertificateId;
  }
  
  public function getPendingManagedCertificateId()
  {
    return $this->pendingManagedCertificateId;
  }
  
  public function setSslManagementType($sslManagementType)
  {
    $this->sslManagementType = $sslManagementType;
  }
  
  public function getSslManagementType()
  {
    return $this->sslManagementType;
  }
}


class_alias(SslSettings::class, 'Google_Service_Appengine_SslSettings');
