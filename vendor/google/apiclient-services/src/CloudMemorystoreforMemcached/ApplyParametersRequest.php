<?php


namespace Google\Service\CloudMemorystoreforMemcached;

class ApplyParametersRequest extends \Google\Collection
{
  protected $collection_key = 'nodeIds';
  
  public $applyAll;
  
  public $nodeIds;

  
  public function setApplyAll($applyAll)
  {
    $this->applyAll = $applyAll;
  }
  
  public function getApplyAll()
  {
    return $this->applyAll;
  }
  
  public function setNodeIds($nodeIds)
  {
    $this->nodeIds = $nodeIds;
  }
  
  public function getNodeIds()
  {
    return $this->nodeIds;
  }
}


class_alias(ApplyParametersRequest::class, 'Google_Service_CloudMemorystoreforMemcached_ApplyParametersRequest');
