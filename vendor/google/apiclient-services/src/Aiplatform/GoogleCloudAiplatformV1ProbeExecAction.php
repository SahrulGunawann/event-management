<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ProbeExecAction extends \Google\Collection
{
  protected $collection_key = 'command';
  
  public $command;

  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
}


class_alias(GoogleCloudAiplatformV1ProbeExecAction::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ProbeExecAction');
