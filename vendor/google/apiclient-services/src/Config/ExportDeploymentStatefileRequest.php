<?php


namespace Google\Service\Config;

class ExportDeploymentStatefileRequest extends \Google\Model
{
  
  public $draft;

  
  public function setDraft($draft)
  {
    $this->draft = $draft;
  }
  
  public function getDraft()
  {
    return $this->draft;
  }
}


class_alias(ExportDeploymentStatefileRequest::class, 'Google_Service_Config_ExportDeploymentStatefileRequest');
