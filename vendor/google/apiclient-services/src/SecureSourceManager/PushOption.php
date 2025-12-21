<?php


namespace Google\Service\SecureSourceManager;

class PushOption extends \Google\Model
{
  
  public $branchFilter;

  
  public function setBranchFilter($branchFilter)
  {
    $this->branchFilter = $branchFilter;
  }
  
  public function getBranchFilter()
  {
    return $this->branchFilter;
  }
}


class_alias(PushOption::class, 'Google_Service_SecureSourceManager_PushOption');
