<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CandidateResponse extends \Google\Model
{
  
  public $candidate;
  
  public $text;
  
  public $value;

  
  public function setCandidate($candidate)
  {
    $this->candidate = $candidate;
  }
  
  public function getCandidate()
  {
    return $this->candidate;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudAiplatformV1CandidateResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CandidateResponse');
