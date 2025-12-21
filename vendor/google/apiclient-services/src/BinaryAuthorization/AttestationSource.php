<?php


namespace Google\Service\BinaryAuthorization;

class AttestationSource extends \Google\Collection
{
  protected $collection_key = 'containerAnalysisAttestationProjects';
  
  public $containerAnalysisAttestationProjects;

  
  public function setContainerAnalysisAttestationProjects($containerAnalysisAttestationProjects)
  {
    $this->containerAnalysisAttestationProjects = $containerAnalysisAttestationProjects;
  }
  
  public function getContainerAnalysisAttestationProjects()
  {
    return $this->containerAnalysisAttestationProjects;
  }
}


class_alias(AttestationSource::class, 'Google_Service_BinaryAuthorization_AttestationSource');
