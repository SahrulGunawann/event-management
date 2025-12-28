<?php


namespace Google\Service\Container;

class KubernetesDashboard extends \Google\Model
{
  
  public $disabled;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
}


class_alias(KubernetesDashboard::class, 'Google_Service_Container_KubernetesDashboard');
