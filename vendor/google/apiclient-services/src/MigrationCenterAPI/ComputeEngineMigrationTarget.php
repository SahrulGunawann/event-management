<?php


namespace Google\Service\MigrationCenterAPI;

class ComputeEngineMigrationTarget extends \Google\Model
{
  protected $shapeType = ComputeEngineShapeDescriptor::class;
  protected $shapeDataType = '';

  
  public function setShape(ComputeEngineShapeDescriptor $shape)
  {
    $this->shape = $shape;
  }
  
  public function getShape()
  {
    return $this->shape;
  }
}


class_alias(ComputeEngineMigrationTarget::class, 'Google_Service_MigrationCenterAPI_ComputeEngineMigrationTarget');
