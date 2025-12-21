<?php


namespace Google\Service\AndroidManagement;

class OncCertificateProvider extends \Google\Collection
{
  protected $collection_key = 'certificateReferences';
  
  public $certificateReferences;
  protected $contentProviderEndpointType = ContentProviderEndpoint::class;
  protected $contentProviderEndpointDataType = '';

  
  public function setCertificateReferences($certificateReferences)
  {
    $this->certificateReferences = $certificateReferences;
  }
  
  public function getCertificateReferences()
  {
    return $this->certificateReferences;
  }
  
  public function setContentProviderEndpoint(ContentProviderEndpoint $contentProviderEndpoint)
  {
    $this->contentProviderEndpoint = $contentProviderEndpoint;
  }
  
  public function getContentProviderEndpoint()
  {
    return $this->contentProviderEndpoint;
  }
}


class_alias(OncCertificateProvider::class, 'Google_Service_AndroidManagement_OncCertificateProvider');
