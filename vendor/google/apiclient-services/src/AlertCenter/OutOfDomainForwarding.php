<?php


namespace Google\Service\AlertCenter;

class OutOfDomainForwarding extends \Google\Model
{
  public $actorEmail;
  public $enableTime;
  public $forwardeeEmail;
  public $ipAddress;

  public function setActorEmail($actorEmail)
  {
    $this->actorEmail = $actorEmail;
  }
  public function getActorEmail()
  {
    return $this->actorEmail;
  }
  public function setEnableTime($enableTime)
  {
    $this->enableTime = $enableTime;
  }
  public function getEnableTime()
  {
    return $this->enableTime;
  }
  public function setForwardeeEmail($forwardeeEmail)
  {
    $this->forwardeeEmail = $forwardeeEmail;
  }
  public function getForwardeeEmail()
  {
    return $this->forwardeeEmail;
  }
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  public function getIpAddress()
  {
    return $this->ipAddress;
  }
}


class_alias(OutOfDomainForwarding::class, 'Google_Service_AlertCenter_OutOfDomainForwarding');
