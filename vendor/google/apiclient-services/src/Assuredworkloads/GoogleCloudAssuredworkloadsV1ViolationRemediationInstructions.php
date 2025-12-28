<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ViolationRemediationInstructions extends \Google\Model
{
  protected $consoleInstructionsType = GoogleCloudAssuredworkloadsV1ViolationRemediationInstructionsConsole::class;
  protected $consoleInstructionsDataType = '';
  protected $gcloudInstructionsType = GoogleCloudAssuredworkloadsV1ViolationRemediationInstructionsGcloud::class;
  protected $gcloudInstructionsDataType = '';

  
  public function setConsoleInstructions(GoogleCloudAssuredworkloadsV1ViolationRemediationInstructionsConsole $consoleInstructions)
  {
    $this->consoleInstructions = $consoleInstructions;
  }
  
  public function getConsoleInstructions()
  {
    return $this->consoleInstructions;
  }
  
  public function setGcloudInstructions(GoogleCloudAssuredworkloadsV1ViolationRemediationInstructionsGcloud $gcloudInstructions)
  {
    $this->gcloudInstructions = $gcloudInstructions;
  }
  
  public function getGcloudInstructions()
  {
    return $this->gcloudInstructions;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ViolationRemediationInstructions::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ViolationRemediationInstructions');
