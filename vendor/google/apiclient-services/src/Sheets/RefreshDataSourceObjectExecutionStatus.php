<?php


namespace Google\Service\Sheets;

class RefreshDataSourceObjectExecutionStatus extends \Google\Model
{
  protected $dataExecutionStatusType = DataExecutionStatus::class;
  protected $dataExecutionStatusDataType = '';
  protected $referenceType = DataSourceObjectReference::class;
  protected $referenceDataType = '';

  
  public function setDataExecutionStatus(DataExecutionStatus $dataExecutionStatus)
  {
    $this->dataExecutionStatus = $dataExecutionStatus;
  }
  
  public function getDataExecutionStatus()
  {
    return $this->dataExecutionStatus;
  }
  
  public function setReference(DataSourceObjectReference $reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(RefreshDataSourceObjectExecutionStatus::class, 'Google_Service_Sheets_RefreshDataSourceObjectExecutionStatus');
