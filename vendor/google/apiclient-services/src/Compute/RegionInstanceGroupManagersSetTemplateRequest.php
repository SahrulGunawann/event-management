<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersSetTemplateRequest extends \Google\Model
{
  
  public $instanceTemplate;

  
  public function setInstanceTemplate($instanceTemplate)
  {
    $this->instanceTemplate = $instanceTemplate;
  }
  
  public function getInstanceTemplate()
  {
    return $this->instanceTemplate;
  }
}


class_alias(RegionInstanceGroupManagersSetTemplateRequest::class, 'Google_Service_Compute_RegionInstanceGroupManagersSetTemplateRequest');
