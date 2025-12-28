<?php


namespace Google\Service\Appengine;

class ListAuthorizedCertificatesResponse extends \Google\Collection
{
  protected $collection_key = 'certificates';
  protected $certificatesType = AuthorizedCertificate::class;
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


class_alias(ListAuthorizedCertificatesResponse::class, 'Google_Service_Appengine_ListAuthorizedCertificatesResponse');
