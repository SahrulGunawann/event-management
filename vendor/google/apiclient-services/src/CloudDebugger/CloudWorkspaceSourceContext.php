<?php


namespace Google\Service\CloudDebugger;

class CloudWorkspaceSourceContext extends \Google\Model
{
  
  public $snapshotId;
  protected $workspaceIdType = CloudWorkspaceId::class;
  protected $workspaceIdDataType = '';

  
  public function setSnapshotId($snapshotId)
  {
    $this->snapshotId = $snapshotId;
  }
  
  public function getSnapshotId()
  {
    return $this->snapshotId;
  }
  
  public function setWorkspaceId(CloudWorkspaceId $workspaceId)
  {
    $this->workspaceId = $workspaceId;
  }
  
  public function getWorkspaceId()
  {
    return $this->workspaceId;
  }
}


class_alias(CloudWorkspaceSourceContext::class, 'Google_Service_CloudDebugger_CloudWorkspaceSourceContext');
