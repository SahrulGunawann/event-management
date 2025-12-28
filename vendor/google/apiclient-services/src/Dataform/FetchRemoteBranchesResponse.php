<?php


namespace Google\Service\Dataform;

class FetchRemoteBranchesResponse extends \Google\Collection
{
  protected $collection_key = 'branches';
  
  public $branches;

  
  public function setBranches($branches)
  {
    $this->branches = $branches;
  }
  
  public function getBranches()
  {
    return $this->branches;
  }
}


class_alias(FetchRemoteBranchesResponse::class, 'Google_Service_Dataform_FetchRemoteBranchesResponse');
