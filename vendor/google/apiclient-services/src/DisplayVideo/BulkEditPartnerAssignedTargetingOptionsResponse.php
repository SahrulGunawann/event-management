<?php


namespace Google\Service\DisplayVideo;

class BulkEditPartnerAssignedTargetingOptionsResponse extends \Google\Collection
{
  protected $collection_key = 'createdAssignedTargetingOptions';
  protected $createdAssignedTargetingOptionsType = AssignedTargetingOption::class;
  protected $createdAssignedTargetingOptionsDataType = 'array';

  
  public function setCreatedAssignedTargetingOptions($createdAssignedTargetingOptions)
  {
    $this->createdAssignedTargetingOptions = $createdAssignedTargetingOptions;
  }
  
  public function getCreatedAssignedTargetingOptions()
  {
    return $this->createdAssignedTargetingOptions;
  }
}


class_alias(BulkEditPartnerAssignedTargetingOptionsResponse::class, 'Google_Service_DisplayVideo_BulkEditPartnerAssignedTargetingOptionsResponse');
