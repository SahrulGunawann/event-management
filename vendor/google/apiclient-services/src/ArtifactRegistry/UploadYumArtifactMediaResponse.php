<?php


namespace Google\Service\ArtifactRegistry;

class UploadYumArtifactMediaResponse extends \Google\Model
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


class_alias(UploadYumArtifactMediaResponse::class, 'Google_Service_ArtifactRegistry_UploadYumArtifactMediaResponse');
