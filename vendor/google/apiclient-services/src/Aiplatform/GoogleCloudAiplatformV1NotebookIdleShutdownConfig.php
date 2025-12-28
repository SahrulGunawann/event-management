<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookIdleShutdownConfig extends \Google\Model
{
  
  public $idleShutdownDisabled;
  
  public $idleTimeout;

  
  public function setIdleShutdownDisabled($idleShutdownDisabled)
  {
    $this->idleShutdownDisabled = $idleShutdownDisabled;
  }
  
  public function getIdleShutdownDisabled()
  {
    return $this->idleShutdownDisabled;
  }
  
  public function setIdleTimeout($idleTimeout)
  {
    $this->idleTimeout = $idleTimeout;
  }
  
  public function getIdleTimeout()
  {
    return $this->idleTimeout;
  }
}


class_alias(GoogleCloudAiplatformV1NotebookIdleShutdownConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookIdleShutdownConfig');
