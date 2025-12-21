<?php


namespace Google\Service\CertificateManager;

class ListCertificateIssuanceConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $certificateIssuanceConfigsType = CertificateIssuanceConfig::class;
  protected $certificateIssuanceConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCertificateIssuanceConfigs($certificateIssuanceConfigs)
  {
    $this->certificateIssuanceConfigs = $certificateIssuanceConfigs;
  }
  
  public function getCertificateIssuanceConfigs()
  {
    return $this->certificateIssuanceConfigs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListCertificateIssuanceConfigsResponse::class, 'Google_Service_CertificateManager_ListCertificateIssuanceConfigsResponse');
