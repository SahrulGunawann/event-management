<?php


namespace Google\Service\Storagetransfer;

class UpdateTransferJobRequest extends \Google\Model
{
  
  public $projectId;
  protected $transferJobType = TransferJob::class;
  protected $transferJobDataType = '';
  
  public $updateTransferJobFieldMask;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setTransferJob(TransferJob $transferJob)
  {
    $this->transferJob = $transferJob;
  }
  
  public function getTransferJob()
  {
    return $this->transferJob;
  }
  
  public function setUpdateTransferJobFieldMask($updateTransferJobFieldMask)
  {
    $this->updateTransferJobFieldMask = $updateTransferJobFieldMask;
  }
  
  public function getUpdateTransferJobFieldMask()
  {
    return $this->updateTransferJobFieldMask;
  }
}


class_alias(UpdateTransferJobRequest::class, 'Google_Service_Storagetransfer_UpdateTransferJobRequest');
