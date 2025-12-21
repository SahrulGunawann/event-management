<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2GetDefaultBranchResponse extends \Google\Model
{
  
  public $branch;
  
  public $note;
  
  public $setTime;

  
  public function setBranch($branch)
  {
    $this->branch = $branch;
  }
  
  public function getBranch()
  {
    return $this->branch;
  }
  
  public function setNote($note)
  {
    $this->note = $note;
  }
  
  public function getNote()
  {
    return $this->note;
  }
  
  public function setSetTime($setTime)
  {
    $this->setTime = $setTime;
  }
  
  public function getSetTime()
  {
    return $this->setTime;
  }
}


class_alias(GoogleCloudRetailV2GetDefaultBranchResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2GetDefaultBranchResponse');
