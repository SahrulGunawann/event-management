<?php


namespace Google\Service\Compute;

class SslCertificatesScopedList extends \Google\Collection
{
  protected $collection_key = 'sslCertificates';
  protected $sslCertificatesType = SslCertificate::class;
  protected $sslCertificatesDataType = 'array';
  protected $warningType = SslCertificatesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setSslCertificates($sslCertificates)
  {
    $this->sslCertificates = $sslCertificates;
  }
  
  public function getSslCertificates()
  {
    return $this->sslCertificates;
  }
  
  public function setWarning(SslCertificatesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(SslCertificatesScopedList::class, 'Google_Service_Compute_SslCertificatesScopedList');
