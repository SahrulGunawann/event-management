<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedTargetingOptionsRequest extends \Google\Collection
{
  protected $collection_key = 'lineItemIds';
  protected $createRequestsType = CreateAssignedTargetingOptionsRequest::class;
  protected $createRequestsDataType = 'array';
  protected $deleteRequestsType = DeleteAssignedTargetingOptionsRequest::class;
  protected $deleteRequestsDataType = 'array';
  
  public $lineItemIds;

  
  public function setCreateRequests($createRequests)
  {
    $this->createRequests = $createRequests;
  }
  
  public function getCreateRequests()
  {
    return $this->createRequests;
  }
  
  public function setDeleteRequests($deleteRequests)
  {
    $this->deleteRequests = $deleteRequests;
  }
  
  public function getDeleteRequests()
  {
    return $this->deleteRequests;
  }
  
  public function setLineItemIds($lineItemIds)
  {
    $this->lineItemIds = $lineItemIds;
  }
  
  public function getLineItemIds()
  {
    return $this->lineItemIds;
  }
}


class_alias(BulkEditAssignedTargetingOptionsRequest::class, 'Google_Service_DisplayVideo_BulkEditAssignedTargetingOptionsRequest');
