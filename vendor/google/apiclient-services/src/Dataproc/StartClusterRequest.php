<?php


namespace Google\Service\Dataproc;

class StartClusterRequest extends \Google\Model
{
  
  public $clusterUuid;
  
  public $requestId;

  
  public function setClusterUuid($clusterUuid)
  {
    $this->clusterUuid = $clusterUuid;
  }
  
  public function getClusterUuid()
  {
    return $this->clusterUuid;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(StartClusterRequest::class, 'Google_Service_Dataproc_StartClusterRequest');
