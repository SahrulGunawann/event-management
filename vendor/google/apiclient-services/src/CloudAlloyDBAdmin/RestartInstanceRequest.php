<?php


namespace Google\Service\CloudAlloyDBAdmin;

class RestartInstanceRequest extends \Google\Collection
{
  protected $collection_key = 'nodeIds';
  
  public $nodeIds;
  
  public $requestId;
  
  public $validateOnly;

  
  public function setNodeIds($nodeIds)
  {
    $this->nodeIds = $nodeIds;
  }
  
  public function getNodeIds()
  {
    return $this->nodeIds;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setValidateOnly($validateOnly)
  {
    $this->validateOnly = $validateOnly;
  }
  
  public function getValidateOnly()
  {
    return $this->validateOnly;
  }
}


class_alias(RestartInstanceRequest::class, 'Google_Service_CloudAlloyDBAdmin_RestartInstanceRequest');
