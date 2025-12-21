<?php


namespace Google\Service\MigrationCenterAPI;

class MigrationInsight extends \Google\Model
{
  protected $computeEngineTargetType = ComputeEngineMigrationTarget::class;
  protected $computeEngineTargetDataType = '';
  protected $fitType = FitDescriptor::class;
  protected $fitDataType = '';

  
  public function setComputeEngineTarget(ComputeEngineMigrationTarget $computeEngineTarget)
  {
    $this->computeEngineTarget = $computeEngineTarget;
  }
  
  public function getComputeEngineTarget()
  {
    return $this->computeEngineTarget;
  }
  
  public function setFit(FitDescriptor $fit)
  {
    $this->fit = $fit;
  }
  
  public function getFit()
  {
    return $this->fit;
  }
}


class_alias(MigrationInsight::class, 'Google_Service_MigrationCenterAPI_MigrationInsight');
