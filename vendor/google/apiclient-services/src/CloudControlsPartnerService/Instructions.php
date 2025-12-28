<?php


namespace Google\Service\CloudControlsPartnerService;

class Instructions extends \Google\Model
{
  protected $consoleInstructionsType = Console::class;
  protected $consoleInstructionsDataType = '';
  protected $gcloudInstructionsType = Gcloud::class;
  protected $gcloudInstructionsDataType = '';

  
  public function setConsoleInstructions(Console $consoleInstructions)
  {
    $this->consoleInstructions = $consoleInstructions;
  }
  
  public function getConsoleInstructions()
  {
    return $this->consoleInstructions;
  }
  
  public function setGcloudInstructions(Gcloud $gcloudInstructions)
  {
    $this->gcloudInstructions = $gcloudInstructions;
  }
  
  public function getGcloudInstructions()
  {
    return $this->gcloudInstructions;
  }
}


class_alias(Instructions::class, 'Google_Service_CloudControlsPartnerService_Instructions');
