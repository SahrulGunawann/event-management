<?php


namespace Google\Service\Container;

class MeshCertificates extends \Google\Model
{
  
  public $enableCertificates;

  
  public function setEnableCertificates($enableCertificates)
  {
    $this->enableCertificates = $enableCertificates;
  }
  
  public function getEnableCertificates()
  {
    return $this->enableCertificates;
  }
}


class_alias(MeshCertificates::class, 'Google_Service_Container_MeshCertificates');
