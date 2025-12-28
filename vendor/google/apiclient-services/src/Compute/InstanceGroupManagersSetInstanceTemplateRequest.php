<?php


namespace Google\Service\Compute;

class InstanceGroupManagersSetInstanceTemplateRequest extends \Google\Model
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


class_alias(InstanceGroupManagersSetInstanceTemplateRequest::class, 'Google_Service_Compute_InstanceGroupManagersSetInstanceTemplateRequest');
