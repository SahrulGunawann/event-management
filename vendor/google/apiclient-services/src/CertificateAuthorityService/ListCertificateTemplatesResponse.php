<?php


namespace Google\Service\CertificateAuthorityService;

class ListCertificateTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $certificateTemplatesType = CertificateTemplate::class;
  protected $certificateTemplatesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCertificateTemplates($certificateTemplates)
  {
    $this->certificateTemplates = $certificateTemplates;
  }
  
  public function getCertificateTemplates()
  {
    return $this->certificateTemplates;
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


class_alias(ListCertificateTemplatesResponse::class, 'Google_Service_CertificateAuthorityService_ListCertificateTemplatesResponse');
