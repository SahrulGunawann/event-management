<?php


namespace Google\Service\SQLAdmin;

class InstancesRotateServerCertificateRequest extends \Google\Model
{
  protected $rotateServerCertificateContextType = RotateServerCertificateContext::class;
  protected $rotateServerCertificateContextDataType = '';

  
  public function setRotateServerCertificateContext(RotateServerCertificateContext $rotateServerCertificateContext)
  {
    $this->rotateServerCertificateContext = $rotateServerCertificateContext;
  }
  
  public function getRotateServerCertificateContext()
  {
    return $this->rotateServerCertificateContext;
  }
}


class_alias(InstancesRotateServerCertificateRequest::class, 'Google_Service_SQLAdmin_InstancesRotateServerCertificateRequest');
