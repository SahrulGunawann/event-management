<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaListCertificatesResponse extends \Google\Collection
{
  protected $collection_key = 'certificates';
  protected $certificatesType = GoogleCloudIntegrationsV1alphaCertificate::class;
  protected $certificatesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCertificates($certificates)
  {
    $this->certificates = $certificates;
  }
  
  public function getCertificates()
  {
    return $this->certificates;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaListCertificatesResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaListCertificatesResponse');
