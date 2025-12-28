<?php


namespace Google\Service\Backupdr;

class FetchMsComplianceMetadataRequest extends \Google\Model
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


class_alias(FetchMsComplianceMetadataRequest::class, 'Google_Service_Backupdr_FetchMsComplianceMetadataRequest');
