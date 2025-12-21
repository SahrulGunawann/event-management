<?php


namespace Google\Service\CCAIPlatform;

class GenerateShiftsRequest extends \Google\Collection
{
  protected $collection_key = 'shiftTemplates';
  protected $employeeInfoType = EmployeeInfo::class;
  protected $employeeInfoDataType = 'array';
  protected $planningHorizonType = PlanningHorizon::class;
  protected $planningHorizonDataType = '';
  protected $shiftTemplatesType = ShiftTemplate::class;
  protected $shiftTemplatesDataType = 'array';
  protected $solverConfigType = SolverConfig::class;
  protected $solverConfigDataType = '';
  protected $workforceDemandsType = WorkforceDemandList::class;
  protected $workforceDemandsDataType = '';

  
  public function setEmployeeInfo($employeeInfo)
  {
    $this->employeeInfo = $employeeInfo;
  }
  
  public function getEmployeeInfo()
  {
    return $this->employeeInfo;
  }
  
  public function setPlanningHorizon(PlanningHorizon $planningHorizon)
  {
    $this->planningHorizon = $planningHorizon;
  }
  
  public function getPlanningHorizon()
  {
    return $this->planningHorizon;
  }
  
  public function setShiftTemplates($shiftTemplates)
  {
    $this->shiftTemplates = $shiftTemplates;
  }
  
  public function getShiftTemplates()
  {
    return $this->shiftTemplates;
  }
  
  public function setSolverConfig(SolverConfig $solverConfig)
  {
    $this->solverConfig = $solverConfig;
  }
  
  public function getSolverConfig()
  {
    return $this->solverConfig;
  }
  
  public function setWorkforceDemands(WorkforceDemandList $workforceDemands)
  {
    $this->workforceDemands = $workforceDemands;
  }
  
  public function getWorkforceDemands()
  {
    return $this->workforceDemands;
  }
}


class_alias(GenerateShiftsRequest::class, 'Google_Service_CCAIPlatform_GenerateShiftsRequest');
