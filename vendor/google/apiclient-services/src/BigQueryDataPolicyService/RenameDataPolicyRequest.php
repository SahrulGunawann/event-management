<?php


namespace Google\Service\BigQueryDataPolicyService;

class RenameDataPolicyRequest extends \Google\Model
{
  
  public $newDataPolicyId;

  
  public function setNewDataPolicyId($newDataPolicyId)
  {
    $this->newDataPolicyId = $newDataPolicyId;
  }
  
  public function getNewDataPolicyId()
  {
    return $this->newDataPolicyId;
  }
}


class_alias(RenameDataPolicyRequest::class, 'Google_Service_BigQueryDataPolicyService_RenameDataPolicyRequest');
