<?php


namespace Google\Service\NetworkSecurity;

class GoogleCloudNetworksecurityV1CertificateProvider extends \Google\Model
{
  protected $certificateProviderInstanceType = CertificateProviderInstance::class;
  protected $certificateProviderInstanceDataType = '';
  protected $grpcEndpointType = GoogleCloudNetworksecurityV1GrpcEndpoint::class;
  protected $grpcEndpointDataType = '';

  
  public function setCertificateProviderInstance(CertificateProviderInstance $certificateProviderInstance)
  {
    $this->certificateProviderInstance = $certificateProviderInstance;
  }
  
  public function getCertificateProviderInstance()
  {
    return $this->certificateProviderInstance;
  }
  
  public function setGrpcEndpoint(GoogleCloudNetworksecurityV1GrpcEndpoint $grpcEndpoint)
  {
    $this->grpcEndpoint = $grpcEndpoint;
  }
  
  public function getGrpcEndpoint()
  {
    return $this->grpcEndpoint;
  }
}


class_alias(GoogleCloudNetworksecurityV1CertificateProvider::class, 'Google_Service_NetworkSecurity_GoogleCloudNetworksecurityV1CertificateProvider');
