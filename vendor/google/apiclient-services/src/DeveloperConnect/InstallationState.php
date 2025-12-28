<?php


namespace Google\Service\DeveloperConnect;

class InstallationState extends \Google\Model
{
  
  public const STAGE_STAGE_UNSPECIFIED = 'STAGE_UNSPECIFIED';
  
  public const STAGE_PENDING_CREATE_APP = 'PENDING_CREATE_APP';
  
  public const STAGE_PENDING_USER_OAUTH = 'PENDING_USER_OAUTH';
  
  public const STAGE_PENDING_INSTALL_APP = 'PENDING_INSTALL_APP';
  
  public const STAGE_COMPLETE = 'COMPLETE';
  
  public $actionUri;
  
  public $message;
  
  public $stage;

  
  public function setActionUri($actionUri)
  {
    $this->actionUri = $actionUri;
  }
  
  public function getActionUri()
  {
    return $this->actionUri;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setStage($stage)
  {
    $this->stage = $stage;
  }
  
  public function getStage()
  {
    return $this->stage;
  }
}


class_alias(InstallationState::class, 'Google_Service_DeveloperConnect_InstallationState');
