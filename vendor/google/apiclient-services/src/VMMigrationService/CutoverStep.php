<?php


namespace Google\Service\VMMigrationService;

class CutoverStep extends \Google\Model
{
  
  public $endTime;
  protected $finalSyncType = ReplicationCycle::class;
  protected $finalSyncDataType = '';
  protected $instantiatingMigratedVmType = InstantiatingMigratedVMStep::class;
  protected $instantiatingMigratedVmDataType = '';
  protected $preparingVmDisksType = PreparingVMDisksStep::class;
  protected $preparingVmDisksDataType = '';
  protected $previousReplicationCycleType = ReplicationCycle::class;
  protected $previousReplicationCycleDataType = '';
  protected $shuttingDownSourceVmType = ShuttingDownSourceVMStep::class;
  protected $shuttingDownSourceVmDataType = '';
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setFinalSync(ReplicationCycle $finalSync)
  {
    $this->finalSync = $finalSync;
  }
  
  public function getFinalSync()
  {
    return $this->finalSync;
  }
  
  public function setInstantiatingMigratedVm(InstantiatingMigratedVMStep $instantiatingMigratedVm)
  {
    $this->instantiatingMigratedVm = $instantiatingMigratedVm;
  }
  
  public function getInstantiatingMigratedVm()
  {
    return $this->instantiatingMigratedVm;
  }
  
  public function setPreparingVmDisks(PreparingVMDisksStep $preparingVmDisks)
  {
    $this->preparingVmDisks = $preparingVmDisks;
  }
  
  public function getPreparingVmDisks()
  {
    return $this->preparingVmDisks;
  }
  
  public function setPreviousReplicationCycle(ReplicationCycle $previousReplicationCycle)
  {
    $this->previousReplicationCycle = $previousReplicationCycle;
  }
  
  public function getPreviousReplicationCycle()
  {
    return $this->previousReplicationCycle;
  }
  
  public function setShuttingDownSourceVm(ShuttingDownSourceVMStep $shuttingDownSourceVm)
  {
    $this->shuttingDownSourceVm = $shuttingDownSourceVm;
  }
  
  public function getShuttingDownSourceVm()
  {
    return $this->shuttingDownSourceVm;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(CutoverStep::class, 'Google_Service_VMMigrationService_CutoverStep');
