<?php


namespace Google\Service\ArtifactRegistry;

class UploadAptArtifactMediaResponse extends \Google\Model
{
  protected $operationType = Operation::class;
  protected $operationDataType = '';

  
  public function setOperation(Operation $operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
}


class_alias(UploadAptArtifactMediaResponse::class, 'Google_Service_ArtifactRegistry_UploadAptArtifactMediaResponse');
