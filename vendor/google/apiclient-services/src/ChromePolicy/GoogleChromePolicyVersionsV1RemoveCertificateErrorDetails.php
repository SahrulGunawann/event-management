<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1RemoveCertificateErrorDetails extends \Google\Collection
{
  protected $collection_key = 'certificateReferences';
  protected $certificateReferencesType = GoogleChromePolicyVersionsV1CertificateReference::class;
  protected $certificateReferencesDataType = 'array';

  
  public function setCertificateReferences($certificateReferences)
  {
    $this->certificateReferences = $certificateReferences;
  }
  
  public function getCertificateReferences()
  {
    return $this->certificateReferences;
  }
}


class_alias(GoogleChromePolicyVersionsV1RemoveCertificateErrorDetails::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1RemoveCertificateErrorDetails');
