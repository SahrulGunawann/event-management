<?php


namespace Google\Service\Storagetransfer;

class RunTransferJobRequest extends \Google\Model
{
  
  public $projectId;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
}


class_alias(RunTransferJobRequest::class, 'Google_Service_Storagetransfer_RunTransferJobRequest');
