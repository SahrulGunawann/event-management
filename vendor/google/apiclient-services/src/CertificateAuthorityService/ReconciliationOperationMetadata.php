<?php


namespace Google\Service\CertificateAuthorityService;

class ReconciliationOperationMetadata extends \Google\Model
{
  
  public $deleteResource;
  
  public $exclusiveAction;

  
  public function setDeleteResource($deleteResource)
  {
    $this->deleteResource = $deleteResource;
  }
  
  public function getDeleteResource()
  {
    return $this->deleteResource;
  }
  
  public function setExclusiveAction($exclusiveAction)
  {
    $this->exclusiveAction = $exclusiveAction;
  }
  
  public function getExclusiveAction()
  {
    return $this->exclusiveAction;
  }
}


class_alias(ReconciliationOperationMetadata::class, 'Google_Service_CertificateAuthorityService_ReconciliationOperationMetadata');
