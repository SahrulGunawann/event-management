<?php


namespace Google\Service\BinaryAuthorization;

class SimpleSigningAttestationCheck extends \Google\Collection
{
  protected $collection_key = 'containerAnalysisAttestationProjects';
  protected $attestationAuthenticatorsType = AttestationAuthenticator::class;
  protected $attestationAuthenticatorsDataType = 'array';
  
  public $containerAnalysisAttestationProjects;

  
  public function setAttestationAuthenticators($attestationAuthenticators)
  {
    $this->attestationAuthenticators = $attestationAuthenticators;
  }
  
  public function getAttestationAuthenticators()
  {
    return $this->attestationAuthenticators;
  }
  
  public function setContainerAnalysisAttestationProjects($containerAnalysisAttestationProjects)
  {
    $this->containerAnalysisAttestationProjects = $containerAnalysisAttestationProjects;
  }
  
  public function getContainerAnalysisAttestationProjects()
  {
    return $this->containerAnalysisAttestationProjects;
  }
}


class_alias(SimpleSigningAttestationCheck::class, 'Google_Service_BinaryAuthorization_SimpleSigningAttestationCheck');
