<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildbotCommandStatus extends \Google\Model
{
  public $code;
  public $message;

  public function setCode($code)
  {
    $this->code = $code;
  }
  public function getCode()
  {
    return $this->code;
  }
  public function setMessage($message)
  {
    $this->message = $message;
  }
  public function getMessage()
  {
    return $this->message;
  }
}


class_alias(GoogleDevtoolsRemotebuildbotCommandStatus::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildbotCommandStatus');
