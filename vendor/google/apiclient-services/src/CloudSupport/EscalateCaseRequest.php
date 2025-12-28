<?php


namespace Google\Service\CloudSupport;

class EscalateCaseRequest extends \Google\Model
{
  protected $escalationType = Escalation::class;
  protected $escalationDataType = '';

  
  public function setEscalation(Escalation $escalation)
  {
    $this->escalation = $escalation;
  }
  
  public function getEscalation()
  {
    return $this->escalation;
  }
}


class_alias(EscalateCaseRequest::class, 'Google_Service_CloudSupport_EscalateCaseRequest');
