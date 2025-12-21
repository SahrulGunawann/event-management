<?php


namespace Google\Service\Compute;

class BulkInsertDiskResource extends \Google\Model
{
  
  public $sourceConsistencyGroupPolicy;

  
  public function setSourceConsistencyGroupPolicy($sourceConsistencyGroupPolicy)
  {
    $this->sourceConsistencyGroupPolicy = $sourceConsistencyGroupPolicy;
  }
  
  public function getSourceConsistencyGroupPolicy()
  {
    return $this->sourceConsistencyGroupPolicy;
  }
}


class_alias(BulkInsertDiskResource::class, 'Google_Service_Compute_BulkInsertDiskResource');
