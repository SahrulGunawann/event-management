<?php


namespace Google\Service\DisplayVideo;

class BulkEditLineItemAssignedTargetingOptionsRequest extends \Google\Collection
{
  protected $collection_key = 'deleteRequests';
  protected $createRequestsType = CreateAssignedTargetingOptionsRequest::class;
  protected $createRequestsDataType = 'array';
  protected $deleteRequestsType = DeleteAssignedTargetingOptionsRequest::class;
  protected $deleteRequestsDataType = 'array';

  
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
}


class_alias(BulkEditLineItemAssignedTargetingOptionsRequest::class, 'Google_Service_DisplayVideo_BulkEditLineItemAssignedTargetingOptionsRequest');
