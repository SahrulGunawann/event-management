<?php


namespace Google\Service\Compute;

class AllocationResourceStatusSpecificSKUAllocation extends \Google\Model
{
  
  public $sourceInstanceTemplateId;
  
  public $utilizations;

  
  public function setSourceInstanceTemplateId($sourceInstanceTemplateId)
  {
    $this->sourceInstanceTemplateId = $sourceInstanceTemplateId;
  }
  
  public function getSourceInstanceTemplateId()
  {
    return $this->sourceInstanceTemplateId;
  }
  
  public function setUtilizations($utilizations)
  {
    $this->utilizations = $utilizations;
  }
  
  public function getUtilizations()
  {
    return $this->utilizations;
  }
}


class_alias(AllocationResourceStatusSpecificSKUAllocation::class, 'Google_Service_Compute_AllocationResourceStatusSpecificSKUAllocation');
