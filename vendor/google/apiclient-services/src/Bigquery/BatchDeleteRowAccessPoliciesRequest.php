<?php


namespace Google\Service\Bigquery;

class BatchDeleteRowAccessPoliciesRequest extends \Google\Collection
{
  protected $collection_key = 'policyIds';
  
  public $force;
  
  public $policyIds;

  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setPolicyIds($policyIds)
  {
    $this->policyIds = $policyIds;
  }
  
  public function getPolicyIds()
  {
    return $this->policyIds;
  }
}


class_alias(BatchDeleteRowAccessPoliciesRequest::class, 'Google_Service_Bigquery_BatchDeleteRowAccessPoliciesRequest');
