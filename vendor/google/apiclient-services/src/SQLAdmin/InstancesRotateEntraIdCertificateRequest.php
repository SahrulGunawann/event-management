<?php


namespace Google\Service\SQLAdmin;

class InstancesRotateEntraIdCertificateRequest extends \Google\Model
{
  protected $rotateEntraIdCertificateContextType = RotateEntraIdCertificateContext::class;
  protected $rotateEntraIdCertificateContextDataType = '';

  
  public function setRotateEntraIdCertificateContext(RotateEntraIdCertificateContext $rotateEntraIdCertificateContext)
  {
    $this->rotateEntraIdCertificateContext = $rotateEntraIdCertificateContext;
  }
  
  public function getRotateEntraIdCertificateContext()
  {
    return $this->rotateEntraIdCertificateContext;
  }
}


class_alias(InstancesRotateEntraIdCertificateRequest::class, 'Google_Service_SQLAdmin_InstancesRotateEntraIdCertificateRequest');
