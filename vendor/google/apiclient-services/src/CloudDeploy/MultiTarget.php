<?php


namespace Google\Service\CloudDeploy;

class MultiTarget extends \Google\Collection
{
  protected $collection_key = 'targetIds';
  
  public $targetIds;

  
  public function setTargetIds($targetIds)
  {
    $this->targetIds = $targetIds;
  }
  
  public function getTargetIds()
  {
    return $this->targetIds;
  }
}


class_alias(MultiTarget::class, 'Google_Service_CloudDeploy_MultiTarget');
