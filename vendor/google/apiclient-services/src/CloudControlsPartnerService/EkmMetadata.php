<?php


namespace Google\Service\CloudControlsPartnerService;

class EkmMetadata extends \Google\Model
{
  
  public const EKM_SOLUTION_EKM_SOLUTION_UNSPECIFIED = 'EKM_SOLUTION_UNSPECIFIED';
  
  public const EKM_SOLUTION_FORTANIX = 'FORTANIX';
  
  public const EKM_SOLUTION_FUTUREX = 'FUTUREX';
  
  public const EKM_SOLUTION_THALES = 'THALES';
  
  public const EKM_SOLUTION_VIRTRU = 'VIRTRU';
  
  public $ekmEndpointUri;
  
  public $ekmSolution;

  
  public function setEkmEndpointUri($ekmEndpointUri)
  {
    $this->ekmEndpointUri = $ekmEndpointUri;
  }
  
  public function getEkmEndpointUri()
  {
    return $this->ekmEndpointUri;
  }
  
  public function setEkmSolution($ekmSolution)
  {
    $this->ekmSolution = $ekmSolution;
  }
  
  public function getEkmSolution()
  {
    return $this->ekmSolution;
  }
}


class_alias(EkmMetadata::class, 'Google_Service_CloudControlsPartnerService_EkmMetadata');
