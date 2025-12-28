<?php


namespace Google\Service\AccessApproval;

class AugmentedInfo extends \Google\Model
{
  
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


class_alias(AugmentedInfo::class, 'Google_Service_AccessApproval_AugmentedInfo');
