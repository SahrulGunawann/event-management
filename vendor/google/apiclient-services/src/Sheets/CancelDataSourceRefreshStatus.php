<?php


namespace Google\Service\Sheets;

class CancelDataSourceRefreshStatus extends \Google\Model
{
  protected $referenceType = DataSourceObjectReference::class;
  protected $referenceDataType = '';
  protected $refreshCancellationStatusType = RefreshCancellationStatus::class;
  protected $refreshCancellationStatusDataType = '';

  
  public function setReference(DataSourceObjectReference $reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
  
  public function setRefreshCancellationStatus(RefreshCancellationStatus $refreshCancellationStatus)
  {
    $this->refreshCancellationStatus = $refreshCancellationStatus;
  }
  
  public function getRefreshCancellationStatus()
  {
    return $this->refreshCancellationStatus;
  }
}


class_alias(CancelDataSourceRefreshStatus::class, 'Google_Service_Sheets_CancelDataSourceRefreshStatus');
