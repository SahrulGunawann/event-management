<?php


namespace Google\Service\MigrationCenterAPI;

class ExecutionReport extends \Google\Model
{
  protected $executionErrorsType = ValidationReport::class;
  protected $executionErrorsDataType = '';
  
  public $framesReported;
  
  public $totalRowsCount;

  
  public function setExecutionErrors(ValidationReport $executionErrors)
  {
    $this->executionErrors = $executionErrors;
  }
  
  public function getExecutionErrors()
  {
    return $this->executionErrors;
  }
  
  public function setFramesReported($framesReported)
  {
    $this->framesReported = $framesReported;
  }
  
  public function getFramesReported()
  {
    return $this->framesReported;
  }
  
  public function setTotalRowsCount($totalRowsCount)
  {
    $this->totalRowsCount = $totalRowsCount;
  }
  
  public function getTotalRowsCount()
  {
    return $this->totalRowsCount;
  }
}


class_alias(ExecutionReport::class, 'Google_Service_MigrationCenterAPI_ExecutionReport');
