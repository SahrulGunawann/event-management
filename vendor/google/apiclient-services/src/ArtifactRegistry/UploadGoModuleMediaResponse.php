<?php


namespace Google\Service\ArtifactRegistry;

class UploadGoModuleMediaResponse extends \Google\Model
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


class_alias(UploadGoModuleMediaResponse::class, 'Google_Service_ArtifactRegistry_UploadGoModuleMediaResponse');
