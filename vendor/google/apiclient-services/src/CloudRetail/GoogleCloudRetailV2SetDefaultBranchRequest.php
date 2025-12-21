<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SetDefaultBranchRequest extends \Google\Model
{
  
  public $branchId;
  
  public $force;
  
  public $note;

  
  public function setBranchId($branchId)
  {
    $this->branchId = $branchId;
  }
  
  public function getBranchId()
  {
    return $this->branchId;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
}


class_alias(GoogleCloudRetailV2SetDefaultBranchRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SetDefaultBranchRequest');
