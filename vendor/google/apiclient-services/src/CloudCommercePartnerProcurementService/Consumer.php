<?php


namespace Google\Service\CloudCommercePartnerProcurementService;

class Consumer extends \Google\Model
{
  
  public $project;

  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
}


class_alias(Consumer::class, 'Google_Service_CloudCommercePartnerProcurementService_Consumer');
