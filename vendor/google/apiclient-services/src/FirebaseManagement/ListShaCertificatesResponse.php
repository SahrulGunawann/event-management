<?php


namespace Google\Service\FirebaseManagement;

class ListShaCertificatesResponse extends \Google\Collection
{
  protected $collection_key = 'certificates';
  protected $certificatesType = ShaCertificate::class;
  protected $certificatesDataType = 'array';

  
  public function setCertificates($certificates)
  {
    $this->certificates = $certificates;
  }
  
  public function getCertificates()
  {
    return $this->certificates;
  }
}


class_alias(ListShaCertificatesResponse::class, 'Google_Service_FirebaseManagement_ListShaCertificatesResponse');
