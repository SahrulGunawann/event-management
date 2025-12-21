<?php


namespace Google\Service\Ideahub;

class GoogleSearchIdeahubV1betaTopicState extends \Google\Model
{
  
  public $dismissed;
  
  public $name;
  
  public $saved;

  
  public function setDismissed($dismissed)
  {
    $this->dismissed = $dismissed;
  }
  
  public function getDismissed()
  {
    return $this->dismissed;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSaved($saved)
  {
    $this->saved = $saved;
  }
  
  public function getSaved()
  {
    return $this->saved;
  }
}


class_alias(GoogleSearchIdeahubV1betaTopicState::class, 'Google_Service_Ideahub_GoogleSearchIdeahubV1betaTopicState');
